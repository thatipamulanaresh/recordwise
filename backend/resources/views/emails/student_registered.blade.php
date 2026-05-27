<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        background-color: #f5f7ff;
        color: #374151;
        line-height: 1.6;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 600px;
        margin: 40px auto;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    .header {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        padding: 32px 24px;
        text-align: center;
    }
    .header h1 {
        color: #ffffff;
        margin: 0;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.025em;
    }
    .content {
        padding: 32px 24px;
    }
    .content p {
        margin-top: 0;
        margin-bottom: 24px;
        font-size: 16px;
    }
    .credentials-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        margin-bottom: 32px;
    }
    .credentials-box h2 {
        color: #0f172a;
        margin-top: 0;
        margin-bottom: 8px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .unique-id {
        color: #4f46e5;
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        letter-spacing: 0.025em;
    }
    .button-container {
        text-align: center;
        margin-bottom: 32px;
    }
    .button {
        display: inline-block;
        background-color: #4f46e5;
        color: #ffffff;
        text-decoration: none;
        padding: 14px 28px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
    }
    .footer {
        background-color: #f8fafc;
        padding: 24px;
        text-align: center;
        border-top: 1px solid #e2e8f0;
    }
    .footer p {
        margin: 0;
        font-size: 14px;
        color: #64748b;
    }
</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>RecordWise</h1>
        </div>
        <div class="content">
            <p>Hello {{ $student->guardian_name ?? 'Guardian' }},</p>
            <p>Your student, <strong>{{ $student->full_name }}</strong>, has been successfully registered in the RecordWise district system.</p>
            
            <p>You can now access their digital profile, health records, and academic achievements through our parent portal.</p>

            <div class="credentials-box">
                <h2>Student Portal Login ID</h2>
                <p class="unique-id">{{ $student->unique_id }}</p>
            </div>

            <div class="button-container">
                <a href="{{ url('/frontend/login.html') }}" class="button">Access Portal Now</a>
            </div>

            <p>Please keep this Unique ID safe, as it serves as your login credential for accessing sensitive student data.</p>
        </div>
        <div class="footer">
            <p>RecordWise District Management System</p>
            <p>If you did not request this registration, please contact your school administrator.</p>
        </div>
    </div>
</body>
</html>
