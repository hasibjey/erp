<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        .verify-card {
            max-width: 500px;
            margin: auto;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 12px;
            font-family: Arial, sans-serif;
            background: #f9fafb;
        }

        .verify-title {
            text-align: center;
            color: #2563eb;
            margin-bottom: 15px;
        }

        .verify-text {
            font-size: 16px;
            color: #374151;
            text-align: center;
        }

        .verify-text-small {
            font-size: 15px;
            color: #4b5563;
            text-align: center;
            margin-top: 10px;
        }

        .verify-code-box {
            margin: 20px 0;
            text-align: center;
        }

        .verify-code {
            font-size: 28px;
            font-weight: bold;
            color: #111827;
            letter-spacing: 5px;
            background: #e0f2fe;
            padding: 10px 20px;
            border-radius: 8px;
            display: inline-block;
        }

        .verify-note {
            font-size: 14px;
            color: #6b7280;
            text-align: center;
        }

        .verify-footer {
            margin-top: 20px;
            font-size: 14px;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>

<body>
    <div
        style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 12px; font-family: Arial, sans-serif; background: #f9fafb;">
        <h2 style="text-align: center; color: #2563eb;">✨ Forgot Password Verification ✨</h2>

        <p style="font-size: 16px; color: #374151;">
            Hello <strong>{{ $user->name ?? 'User' }}</strong> 👋,
        </p>
        <p style="font-size: 15px; color: #4b5563;">
            We received a request to reset the password for your account associated with this email address.
        </p>

        <div style="margin: 20px 0;">
            <span
                style="font-size: 28px; font-weight: bold; color: #111827; letter-spacing: 5px; background: #e0f2fe; padding: 10px 20px; border-radius: 8px;">
                {{ $code }}
            </span>
        </div>

        <p style="font-size: 15px; color: #4b5563;">
            If you made this request, please use the verification code below to proceed. If you didn't request a password reset, you can safely ignore this email.
        </p>

        <p style="font-size: 14px; color: #6b7280;">
            This code will expire in <strong>10 minutes</strong>.
            If you didn’t request this, you can safely ignore this message.
        </p>

        <p style="margin-top: 20px; font-size: 14px; color: #9ca3af;">
            With love 💕,
            <br>
            <strong>{{ config('app.name') }}</strong> Team
        </p>
    </div>

</body>

</html>
