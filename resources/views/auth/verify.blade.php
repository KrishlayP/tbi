<div style="background-color: #f5f5f5; padding: 20px; border-top: 7px solid #00227c;">
    <table border="0" cellspacing="0" cellpadding="0" width="100%" style="max-width: 600px; background-color: #ffffff; margin: 0 auto; ">
        <tbody>
            <tr>
                <td style="text-align: left; padding: 20px;">
                    <a href="https://www.siicincubator.com/" target="_blank">
                        <img src="{{ URL::to('assets/img/mail_logo.png') }}" alt="SIIC Logo" title="Click to visit SIIC homepage" style="max-width: 50%; height: auto; display: block;">
                    </a>
                </td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 20px;">
                    {!! $mail_data['email_body'] !!}
                </td>
            </tr>
        </tbody>
    </table>

    <p style="color: rgb(34, 34, 34); font-family: 'Trebuchet MS', Geneva, sans-serif; font-size: 18.6667px; text-align: center; margin: 20px 0;">
        <span style="font-size: 12pt;">This email was emailed to
            <strong>
                <a href="mailto:{{ $mail_data['email_to'] }}" target="_blank" style="color: rgb(17, 85, 204);">
                    {{ $mail_data['email_to'] }}
                </a>
            </strong> by
            <strong>SIIC, IIT Kanpur.</strong>
            {{-- <br>Feel free to contact us for any assistance at
            <strong>&nbsp;&nbsp;
                <a href="mailto:siic@iitk.ac.in" target="_blank" style="color: rgb(17, 85, 204);">
                    siic@iitk.ac.in
                </a>
            </strong>. --}}
        </span>
    </p>
</div>
