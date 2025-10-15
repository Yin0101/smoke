<table style="background-color:#edf2f7;margin:0;padding:0;width:100%">
    <tbody>
        <tr>
            <td align="center">
                <table>
                    <tbody>
                        <tr>
                            <td style="padding:25px 0;text-align:center;font-weight:bold;font-size:20px">
                                System Admin User Login Verification
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <table style="background-color:#ffffff;margin:0 auto;width:570px">
                                    <tbody>
                                        <tr>
                                            <td style="padding:32px">
                                                <p style="text-align:center;color:rgb(61,72,82);font-size:20px;font-weight:bold;">
                                                        Verify your login
                                                </p>
                                                <p style="text-align:center;color:rgb(61,72,82);">
                                                    <span style="color:rgb(113,128,150);font-size:small;font-weight:normal">
                                                        Your one-time passcode of login is
                                                    </span>
                                                </p>
                                                <h1 style="text-align:center;color:rgb(61,72,82);font-weight:bold;">{{ $otp }}</h1>
                                                <div style="line-height: 1.5rem;">
                                                    To complete your process, please enter this code in the appropriate field in the admin panel. (The code will expire in 5 minutes.)
                                                </div><br>
                                                <div>
                                                    This email is sent to {{ $email }}
                                                </div>
                                                <br><br>
                                                <table style="border-top:1px solid #e8e5ef;margin-top:25px;padding-top:25px">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <p style="line-height:1.5em;text-align:left;font-size:14px">
                                                                    You received this email because you login to the system admin.<br>
                                                                    If you did not request this code, please ignore this email; and we strongly advise you to change your user password immediately.
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <table width="570">
                            <tbody>
                                <tr>
                                    <td style="padding:32px">
                                        <p style="line-height:1.5em;color:rgb(176,173,197);text-align:center">
                                            This is an email sent by an automated system. Please do not reply to this email.<br>
                                        </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>