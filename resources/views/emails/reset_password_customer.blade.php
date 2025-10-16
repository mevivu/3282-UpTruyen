<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('reset_password') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .email-container {
            max-width: 600px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }

        .email-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 300% 100%;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .lock-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            position: relative;
            z-index: 1;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .lock-icon svg {
            width: 40px;
            height: 40px;
            fill: white;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .header p {
            font-size: 16px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .content {
            padding: 40px 30px;
        }

        .greeting {
            font-size: 18px;
            color: #2d3748;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .username-highlight {
            color: #667eea;
            font-weight: 600;
            background: linear-gradient(135deg, #667eea, #764ba2);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .message {
            font-size: 16px;
            color: #4a5568;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .reset-button-container {
            text-align: center;
            margin: 40px 0;
        }

        .reset-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            padding: 16px 40px;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .reset-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .reset-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }

        .reset-button:hover::before {
            left: 100%;
        }

        .reset-button:active {
            transform: translateY(0);
        }

        .warning-box {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            border-left: 4px solid #e53e3e;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
        }

        .warning-box p {
            color: #c53030;
            font-size: 14px;
            margin: 0;
            line-height: 1.5;
        }

        .info-box {
            background: linear-gradient(135deg, #bee3f8 0%, #90cdf4 100%);
            border-left: 4px solid #3182ce;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
        }

        .info-box p {
            color: #2c5282;
            font-size: 14px;
            margin: 0;
            line-height: 1.5;
        }

        .footer {
            background: #f7fafc;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }

        .footer p {
            color: #718096;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .company-info {
            color: #a0aec0;
            font-size: 12px;
            line-height: 1.5;
        }

        .social-links {
            margin: 20px 0;
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            margin: 0 10px;
            color: white;
            text-decoration: none;
            line-height: 40px;
            transition: transform 0.3s ease;
        }

        .social-links a:hover {
            transform: translateY(-3px);
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .content,
            .header,
            .footer {
                padding: 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .reset-button {
                padding: 14px 30px;
                font-size: 15px;
            }
        }

        /* Animation for the entire container */
        .email-container {
            animation: slideIn 0.8s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f5f5f5;">
    <!-- Wrapper table - kỹ thuật phổ biến để căn giữa trong email -->
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
        style="max-width: 600px; margin: 0 auto;">
        <tr>
            <td style="padding: 20px;">
                <!-- Email container -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                    style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="padding: 30px;">
                            <!-- Content -->
                            <div class="content" style="color: #444444; line-height: 1.6;">
                                <div class="greeting" style="margin-bottom: 20px;">
                                    {{ __('greeting_hello') }} <span class="username-highlight"
                                        style="font-weight: bold; color: #4a6bff;">{{ $username }}</span>! 👋
                                </div>

                                <div class="message" style="margin-bottom: 25px;">
                                    {{ __('reset_password_message') }}
                                </div>

                                <div class="reset-button-container" style="margin-bottom: 30px; text-align: center;">
                                    <a href="{{ $resetLink }}" class="reset-button"
                                        style="display: inline-block; background-color: #4a6bff; color: #ffffff; text-decoration: none; padding: 12px 25px; border-radius: 5px; font-weight: bold;">
                                        🔐 {{ __('reset_password_button') }}
                                    </a>
                                </div>

                                <div class="info-box"
                                    style="background-color: #f8f9ff; border-left: 4px solid #4a6bff; padding: 15px; margin-bottom: 20px;">
                                    <p style="margin: 0;"><strong>💡 {{ __('note_label') }}:</strong>
                                        {{ __('link_expiry_note') }}</p>
                                </div>

                                <div class="warning-box"
                                    style="background-color: #fff8f8; border-left: 4px solid #ff4a4a; padding: 15px; margin-bottom: 20px;">
                                    <p style="margin: 0;"><strong>⚠️ {{ __('important_label') }}:</strong>
                                        {{ __('security_warning') }}</p>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="footer"
                                style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eeeeee; color: #888888; font-size: 14px;">
                                <p style="margin-bottom: 20px;">{{ __('automated_email_notice') }}</p>

                                <div class="company-info">
                                    <p style="margin: 5px 0;"><strong>{{ __('company_name') }}</strong></p>
                                    <p style="margin: 5px 0;">📍 {{ __('company_address') }}</p>
                                    <p style="margin: 5px 0;">📞 {{ __('company_phone') }} | ✉️
                                        {{ __('company_email') }}</p>
                                    <p style="margin: 5px 0;">{{ __('copyright_notice') }}</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
