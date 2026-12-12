@extends('mails.layouts.main')

@section('body')
    <table style="width:100%;max-width:640px;margin:0 auto;background-color:#ffffff;">
        <tbody>
            <tr>
                <td style="padding: 30px 30px 20px">
                    {{ __('mail.user_submission_rejected.greeting', $data) }}
                </td>
            </tr>
            <tr>
                <td style="padding: 0 30px 20px">
                    {!! __('mail.user_submission_rejected.message', $data) !!}
                </td>
            </tr>
            <tr>
                <td style="padding: 0 30px 20px">
                    <strong>{{ __('mail.user_submission_rejected.rejection_reason') }}:</strong>
                    <br/>
                    {!! data_get($data, 'rejection_reason') !!}
                </td>
            </tr>
            <tr>
                <td style="padding: 0 30px 20px">
                    <a href="{{ data_get($data, 'redirect_url') }}"
                        style="background-color:#FF3B30;border-radius:4px;color:#ffffff;display:inline-block;font-size:13px;font-weight:600;line-height:44px;text-align:center;text-decoration:none;text-transform: uppercase; padding: 0 30px">
                        {{ __('mail.view_detail') }}
                    </a>
                </td>
            </tr>
            <tr>
                <td style="padding: 0 30px 10px">
                    <h4
                        style="font-size: 15px; color: #000000; font-weight: 600; margin: 0; text-transform: uppercase; margin-bottom: 10px">
                        {{ __('mail.or') }}
                    </h4>
                    {{ __('mail.paste_link_to_browser') }}
                    <br />
                    <a href="#"
                        style="color: #6576ff; text-decoration:none;word-break: break-all;">{{ data_get($data, 'redirect_url') }}</a>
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
