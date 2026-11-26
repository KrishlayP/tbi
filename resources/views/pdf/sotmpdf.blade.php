<!DOCTYPE html>
<html>

<head>
  <title>SOTM-Nomination Details</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
  body {
    margin: 0;
    padding: 0;
  }

  header {
    text-align: center;
    padding: 5px;
    background-color: #f0f0f0;
    /* Add a background color if needed */
  }

  .logoAndName {
    display: flex;
    flex-direction: column;
  }

  .logoAndName img {
    max-width: 10%;
    height: auto;
  }

  .table th,
  .table td {
    word-wrap: break-word;
  }
  </style>

</head>

<body>

  <table cellspacing="0" cellpadding="1" style="margin-top: 1px; width: 100%;">
    <tr>
      <td style="vertical-align: top; text-align: left; height: 10%;">
        <img src="assets/img/siiclogo_single.png" alt="SIIC Logo" style="max-width: 90%;">
      </td>
      <td style="width: 50%;">
        <h2>SIIC FIRST IIT KANPUR</h2>
      </td>
    </tr>
  </table>
  <hr style="border: none; height: 1px; background-color: #000;">

  <div class="container">
    <div class="sectionTitle" style="text-align: center; margin-top: 20px;">
      <b><u>Nomination - Star of the Month</u></b>
    </div><br><br>


    <table class="table">
      <tbody >
        @foreach ($approvedSotm as $key => $item)
        <tr>
          <td><b>Employee Name : </b> {{ $empoyee_name }} </td>
        </tr><br>
        <tr>
          <td><b>Department : </b>{{ $item->department->department ?? 'N/A' }}</td> <br>
        </tr><br>
        <tr>
          <td><b>Nominated By : </b>{{ $nominatedBy }}</td> <br>
        </tr><br>
        <tr>
          <td><b>Nominated Month and Year: </b>{{ $item->nominated_month }}, {{ $item->nomination_for_year }}</td>
        </tr><br>
        <tr>
          <td><b>Nominated Category : </b> {{ $item->nominated_category }} </td>
        </tr><br>
        <tr>
          <td><b>Nominated Reason : </b>{{ $item->nominated_reason }}</td>
        </tr><br>
        <tr>
          <td><b>User Contribution : </b> {{ $item->user_contribution }}</td>
        </tr>

        @endforeach
      </tbody>
    </table><br><br>


  </div>

  <table border="2" cellspacing="0" cellpadding="10" style="margin-top: 20px; width: 100%;">
    <tr>
      <td style="vertical-align: top; text-align: center; height: 100px;"> Selection Remark</td>
      <td style="vertical-align: top; text-align: center; height: 100px;"> Approved by</td>
    </tr>
  </table>


  <footer><br><br><br><br><br><br><br><br><br><br><br><br><br>
    <hr style="border: none; height: 1px; background-color: #000;">
    <p style="text-align: left; margin-left: 10px; font-size: 12px;">Powered by SGCC</p>
  </footer>


</body>

</html>
