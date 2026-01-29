<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Helvetica', 'Arial', sans-serif;
            color: #374151;
            line-height: 1.6;
            background-color: #f9fafb;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);
            padding: 40px 20px;
            text-align: center;
            color: white;
        }
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 40px;
        }
        h1 {
            color: #0284c7;
            font-size: 26px;
            margin: 20px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 3px solid #06b6d4;
        }
        h2 {
            color: #0284c7;
            font-size: 20px;
            margin: 20px 0 12px 0;
            font-weight: 600;
        }
        h3 {
            color: #0369a1;
            font-size: 16px;
            margin: 15px 0 10px 0;
        }
        p {
            margin: 12px 0;
            color: #4b5563;
            line-height: 1.7;
        }
        strong, b {
            color: #1f2937;
            font-weight: 600;
        }
        em, i {
            color: #6b7280;
        }
        ul, ol {
            margin: 15px 0 15px 20px;
            color: #4b5563;
        }
        li {
            margin: 8px 0;
            line-height: 1.7;
        }
        a {
            color: #0284c7;
            text-decoration: none;
            transition: color 0.2s;
        }
        a:hover {
            color: #0369a1;
            text-decoration: underline;
        }
        .footer {
            background-color: #f3f4f6;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            margin: 5px 0;
        }
        .divider {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; margin-bottom: 15px;">
                <img src="{{ config('app.url') }}/seawear_logo_blue2.png" alt="Seawear Studio Logo" style="height: 60px; width: 60px; margin-bottom: 10px;" />
                <h1 style="display: inline; margin: 0; font-size: 28px; color: white;">Seawear Studio</h1>
            </div>
        </div>
        <div class="content">
            {!! $slot !!}
        </div>
        <div class="footer">
            <p><strong>{{ \App\Models\Settings::getData('company_name') ?? 'Seawear Studio' }}</strong></p>
            <p>📧 {{ \App\Models\Settings::getData('email') ?? 'hello@seawear.studio' }} | 📞 {{ \App\Models\Settings::getData('phone') ?? '+1 (555) 123-4567' }}</p>
            <p>Custom Marine Wear | Function Meets Style</p>
        </div>
    </div>
</body>
</html>
