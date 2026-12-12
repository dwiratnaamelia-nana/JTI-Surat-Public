@extends('mails.layouts.main')

@section('body')
    <table style="width:100%;max-width:640px;margin:0 auto;background-color:#ffffff;">
        <tbody>
            <tr>
                <td style="padding: 30px 30px 20px">
                    {{ __('mail.user_reset_password.greeting', $data) }}
                </td>
            </tr>
            <tr>
                <td style="padding: 0 30px 20px">
                    {!! __('mail.user_reset_password.message') !!}
                </td>
            </tr>
            <tr>
                <td style="padding: 0 30px 30px">
                    {!! __('mail.closing', $data) !!}
                </td>
            </tr>
        </tbody>
    </table>
@endsection
