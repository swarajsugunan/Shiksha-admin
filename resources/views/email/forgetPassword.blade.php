<h1 style="font-family: Arial, sans-serif; color: #333; text-align: center; font-size: 24px;">Forgot Password Email</h1>

<p style="font-family: Arial, sans-serif; color: #555; font-size: 16px; text-align: center; line-height: 1.5;">
    You can reset your password using the link below:
</p>

<div style="text-align: center; margin-top: 20px;">
    <a href="{{ route('reset.password.get', $token) }}" 
       style="background-color: #4CAF50; color: white; padding: 12px 24px; text-decoration: none; font-size: 18px; border-radius: 5px; display: inline-block; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: background-color 0.3s ease;">
        Reset Password
    </a>
</div>
