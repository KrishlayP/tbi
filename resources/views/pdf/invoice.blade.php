<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            text-align: center;
        }

        #header-container {
            margin: 10px 0;
        }


        h2,
        h3 {
            margin: 0;
        }

        hr {
            margin: 10px 0;
        }

        .invoice-heading {
            padding-top: 20px;

        }

        .split-container {
            display: flex;
            justify-content: space-between;
            padding-top: 45px;
            padding-left: 70px;
        }

        .split-table {
            width: 48%;
            text-align: left;
            display: inline-block;
        }


        .particulars {
            width: 100%;
            margin: auto;
            border-collapse: collapse;
            border: 1px solid black;
            padding-top: 30px;
        }

        .particulars th,
        .particulars td {
            border: 1px solid black;
            padding: 8px;
        }

        .thead {
            background-color: #f2f2f2;
        }

        .signature {
            text-align: right;
            padding-top: 100px;
        }

        .col-container {
            padding-top: 50px;
            padding-left: 90px;

        }

        .two-column-table {
            border-collapse: collapse;
            border: 1px solid black;


            text-align: center;

        }

        thead {
            padding-top: 50px;
        }

        .left {
            border-right: 1px solid black;
            text-align: center;


        }

        .right {
            border-left: 1px solid black;
            padding-right: 60px;
            text-align: center;


        }

        .center {
            text-align: center;
            padding-left: 20px;
        }
    </style>
</head>

<body>

    <div id="header-container">
        <h2>SIIC FIRST IIT KANPUR</h2>
        <hr>
        <h2 class="invoice-heading">Travel Details</h2>
    </div>

    <div class="split-container">
        <div class="split-table r">
            <p><strong>Reference No</strong>: {{ $travel->trv_ref_no }}</p>
            <p><strong>Emp ID</strong>: {{ $travel->user_id }}</p>
            <p><strong>Programme Name</strong>: {{$travel->other_cost_center }}</p>
            <p><strong>Designation</strong>: {{$travel->name}}</p>
        </div>
        <div class="split-table">


            <p><strong>Travel From Date </strong>:{{$travel->trv_from_date }}</p>
            <p><strong>Travel To Date </strong>: {{$travel->trv_to_date }}</p>
            <p><strong>Purpose of journey</strong>: {{ $travel->trv_purpose }}</p>

        </div>
    </div>
    <h3>PARTICULARS OF JOURNEY :</h3>

    <table class="particulars">
        <thead class="thead">
            <tr>
                <th>S. No.</th>
                <th>Expence Type</th>
                <th>Expence Other</th>
                <th>Expence Date</th>
                <th>Invoice No</th>
                <th>Claimed Amount</th>
                <th>Approve Amount</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($post_travel as $key => $item)
            <tr>

                <td>{{ $item->exp_sr_no }}</td>
                <td>{{ $item->exp_type }}</td>
                <td>{{ $item->exp_others }}</td>
                <td>{{ date('d-M-Y', strtotime($item->exp_date)) }}</td>
                <td>{{ $item->exp_invoice_no }}</td>
                <td>{{ $item->exp_amount }}</td>
                <td></td>

            </tr> @endforeach
        </tbody>
        <tfoot>
            @foreach ($post_travel as $key => $item)
            <tr>
                <td colspan="5">Total Amount (in INR)</td>
                <td colspan="2">{{ $item->total_exp_amount }} Rs.</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="7">Payment Mode: &nbsp;&nbsp;&nbsp;1-Cash(&nbsp; ) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 2-Online( &nbsp; )
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3-Bank(&nbsp; )</td>
            </tr>
        </tfoot>
    </table>

    <h3 class="signature">Signature</h3>

    <div class="col-container">
        <table class="two-column-table">
            <thead>
                <tr>
                    <th>Bank Details</th>
                    <th class="right center"><strong>Remark (If any)</strong></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="left">
                        <p>Foundation for Innovation &amp; Re In Sc &amp; Tec <br>
                            A/c No.- 50100297058924 <br>
                            IFSC- HDFC0000127 Bank Name- HDFC Bank <br>
                            Branch- Civil Lines, Kanpur- 208001</p>
                    </td>
                    <td>
                        <p class="d"><!-- Add your remark here --></p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>