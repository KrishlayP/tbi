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

class IncubatedStartupsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        $programs = DB::table('program')
            ->select('startup_id', DB::raw("GROUP_CONCAT(DISTINCT name ORDER BY name SEPARATOR ', ') as program_names"))
            ->groupBy('startup_id');

        $periods = DB::table('incubation_period')
            ->select(
                'startup_id',
                DB::raw('MIN(agreement_date) as agreement_date'),
                DB::raw('MAX(expiry_date) as expiry_date')
            )
            ->groupBy('startup_id');

        return DB::table('incubation_form')
            ->leftJoinSub($programs, 'startup_programs', function ($join) {
                $join->on('startup_programs.startup_id', '=', 'incubation_form.id');
            })
            ->leftJoinSub($periods, 'startup_periods', function ($join) {
                $join->on('startup_periods.startup_id', '=', 'incubation_form.id');
            })
            ->where(function ($query) {
                $query->where('incubation_form.status', 'Incubated')
                    ->orWhere('incubation_form.iitk_alumni', 'FEP');
            })
            ->whereNotIn('incubation_form.status', ['New Application', 'Graduated'])
            ->orderByDesc('incubation_form.created_at')
            ->select(
                'incubation_form.*',
                'startup_programs.program_names',
                'startup_periods.agreement_date',
                'startup_periods.expiry_date'
            )
            ->get();
    }

    public function headings(): array
    {
        return [
            'Reference',
            'Startup Name',
            'Status',
            'Vertical',
            'Sector',
            'Mode of Incubation',
            'Agreement Date',
            'Expiry Date',
            'Program Name',
            'Email',
            'Mobile Number',
            'Website',
            'City',
            'Year of Incorporation',
            'CIN',
            'DPIIT',
        ];
    }

    public function map($startup): array
    {
        return [
            $startup->incubation_ref_no,
            $startup->startup_name,
            $startup->status,
            $startup->domain,
            $startup->sector,
            $startup->mode_of_incubation,
            $this->formatDate($startup->agreement_date),
            $this->formatDate($startup->expiry_date),
            $startup->iitk_alumni === 'FEP' ? 'FEP' : $startup->program_names,
            $startup->email_id,
            $startup->mobile_number,
            $startup->website,
            $startup->city,
            $startup->year_of_incorporation,
            $startup->cin,
            $startup->dpiit,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->setAutoFilter($sheet->calculateWorksheetDimension());
        $sheet->freezePane('A2');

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

    private function formatDate($date): ?string
    {
        return $date ? Carbon::parse($date)->format('Y-m-d') : null;
    }
}
