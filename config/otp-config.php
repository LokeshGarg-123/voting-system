<?php

// OTP Configuration Settings for SMS Service Integration

return [
    'sms_service' => 'example_sms_service', // Name of the SMS service provider
    'api_key' => 'your_api_key_here', // API key for accessing the SMS service
    'sender_id' => 'YOUR_SENDER_ID', // Sender ID as registered with the SMS service
    'otp_length' => 6, // Length of the OTP to be generated
    'expiry_time' => 300, // OTP expiry time in seconds
    'message_template' => 'Your OTP is {{otp}}. It is valid for {{expiry}} seconds.', // Template for the OTP message
];
