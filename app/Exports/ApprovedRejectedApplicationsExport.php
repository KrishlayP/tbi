<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ApprovedRejectedApplicationsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(
        private readonly Carbon $fromDate,
        private readonly Carbon $toDate,
        private readonly ?string $domain = null,
        private readonly bool $eecCompletedOnly = false,
        private readonly bool $iecCompletedOnly = false
    ) {
    }

    public function collection()
    {
        $query = DB::table('incubation_form as application')
            ->leftJoin('incubation_process as process', 'process.startup_id', '=', 'application.id')
            ->whereBetween('application.apply_date', [
                $this->fromDate->toDateString(),
                $this->toDate->toDateString(),
            ]);

        if ($this->domain !== null) {
            $query->where('application.domain', $this->domain);
        }

        if ($this->eecCompletedOnly && $this->iecCompletedOnly) {
            $query->where(function ($statusQuery) {
                $statusQuery->where('process.eec_status', 1)
                    ->orWhere('process.iec_mom_status', 1);
            });
        } elseif ($this->eecCompletedOnly) {
            $query->where('process.eec_status', 1);
        } elseif ($this->iecCompletedOnly) {
            $query->where('process.iec_mom_status', 1);
        }

        return $query
            ->orderBy('application.apply_date')
            ->orderBy('application.id')
            ->select(
                'application.incubation_ref_no',
                'application.startup_name',
                'application.status',
                'application.apply_date',
                'application.domain',
                'process.application_status',
                'process.incubationManager_action',
                'process.portfolioManager_action',
                'process.feedback_status',
                'process.feedback_override_status',
                'process.assigned_vertical_head_action',
                'process.switched_vertical_head_action',
                'process.l3_action',
                'process.upload_document_status',
                'process.document_satisfaction_status',
                'process.eec_status',
                'process.mom_upload_status',
                'process.mou_upload_status',
                'process.incubation_certificate_action'
            )
            ->get();
    }

    public function headings(): array
    {
        return [
            'Reference No.',
            'Company/Individual',
            'Result',
            'Applied Date',
            'Domain',
        ];
    }

    public function map($application): array
    {
        return [
            $application->incubation_ref_no,
            $application->startup_name,
            $this->currentStage($application),
            $application->apply_date ? Carbon::parse($application->apply_date)->format('Y-m-d') : null,
            $application->domain,
        ];
    }

    private function currentStage($application): string
    {
        if (strcasecmp((string) $application->status, 'Rejected') === 0 || in_array((int) $application->application_status, [2, 3, 4], true)) {
            return 'Rejected';
        }

        if (strcasecmp((string) $application->status, 'Incubated') === 0) {
            return 'Approved / Incubated';
        }

        if (strcasecmp((string) $application->status, 'Graduated') === 0) {
            return 'Graduated';
        }

        if (strcasecmp((string) $application->status, 'Expired') === 0) {
            return 'Expired';
        }

        if ((int) $application->incubation_certificate_action === 1) {
            return 'Startup Onboarding';
        }

        if ((int) $application->mou_upload_status === 1) {
            return 'Final Approval';
        }

        if ((int) $application->mom_upload_status === 1) {
            return 'Agreement';
        }

        if ((int) $application->eec_status === 1) {
            return 'MOM Upload';
        }

        if ((int) $application->upload_document_status === 1 && (int) $application->document_satisfaction_status === 0) {
            return 'Pending EEC';
        }

        if ((int) $application->l3_action === 1 && (int) $application->application_status === 1) {
            return 'Legal Team';
        }

        if ((int) $application->assigned_vertical_head_action === 1 || (int) $application->switched_vertical_head_action === 1) {
            return 'IEC / PIC Review';
        }

        if ((int) $application->feedback_status === 1 || (int) $application->portfolioManager_action === 1) {
            return 'Vertical Head';
        }

        if ((int) $application->incubationManager_action === 1) {
            return 'Portfolio Manager';
        }

        return 'New Application';
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');
        $sheet->setAutoFilter($sheet->calculateWorksheetDimension());

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['argb' => 'FF4F46E5'],
                ],
            ],
        ];
    }
}
