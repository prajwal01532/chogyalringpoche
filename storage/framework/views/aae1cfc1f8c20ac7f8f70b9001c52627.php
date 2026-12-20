<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FAF8F5; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #2C2520;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 16px; border: 1px solid rgba(216, 124, 46, 0.1); overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.04);">
        <!-- Header -->
        <tr>
            <td style="background-color: #FAF8F5; padding: 32px; text-align: center; border-bottom: 1px solid rgba(216, 124, 46, 0.1);">
                <h1 style="margin: 0; font-family: 'Cormorant Garamond', 'Georgia', serif; font-size: 24px; font-weight: 600; color: #2C2520; letter-spacing: 0.02em;">New Contact Inquiry</h1>
                <p style="margin: 4px 0 0; font-size: 13px; color: #D87C2E; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em;">Chogyal Rinpoche Website</p>
            </td>
        </tr>
        
        <!-- Content -->
        <tr>
            <td style="padding: 40px 32px;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <!-- Sender Details -->
                    <tr>
                        <td style="padding-bottom: 24px;">
                            <p style="margin: 0 0 6px; font-size: 11px; font-weight: 700; color: #D87C2E; text-transform: uppercase; letter-spacing: 0.08em;">From</p>
                            <p style="margin: 0; font-size: 16px; font-weight: 600; color: #2C2520;"><?php echo e($contactMessage->name); ?></p>
                            <p style="margin: 2px 0 0; font-size: 14px; color: #7E7367;"><?php echo e($contactMessage->email); ?></p>
                        </td>
                    </tr>
                    
                    <!-- Subject -->
                    <tr>
                        <td style="padding-bottom: 24px; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 24px;">
                            <p style="margin: 0 0 6px; font-size: 11px; font-weight: 700; color: #D87C2E; text-transform: uppercase; letter-spacing: 0.08em;">Subject</p>
                            <p style="margin: 0; font-size: 16px; font-weight: 600; color: #2C2520;"><?php echo e($contactMessage->subject); ?></p>
                        </td>
                    </tr>
                    
                    <!-- Message -->
                    <tr>
                        <td style="padding-bottom: 12px; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 24px;">
                            <p style="margin: 0 0 12px; font-size: 11px; font-weight: 700; color: #D87C2E; text-transform: uppercase; letter-spacing: 0.08em;">Message</p>
                            <div style="background-color: #FAF8F5; border-radius: 12px; padding: 20px; font-size: 15px; line-height: 1.6; color: #5C5248; border: 1px solid rgba(0,0,0,0.03); white-space: pre-wrap;"><?php echo e($contactMessage->message); ?></div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- Footer -->
        <tr>
            <td style="background-color: #FAF8F5; padding: 24px 32px; text-align: center; border-top: 1px solid rgba(0,0,0,0.05);">
                <p style="margin: 0; font-size: 12px; color: #9E9285;">This message was sent from the contact form on chogyalrinpoche.com.</p>
                <p style="margin: 4px 0 0; font-size: 11px; color: #9E9285; font-weight: 600;"><?php echo e(now()->format('Y-m-d H:i:s')); ?></p>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/emails/contact-message.blade.php ENDPATH**/ ?>