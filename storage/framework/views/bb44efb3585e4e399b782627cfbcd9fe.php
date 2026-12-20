<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($course ? $course->title : 'Sign in'); ?></title>
</head>
<body style="margin: 0; padding: 0; background-color: #FAF8F5; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #2C2520;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 16px; border: 1px solid rgba(216, 124, 46, 0.1); overflow: hidden;">
        <tr>
            <td style="background-color: #FAF8F5; padding: 32px; text-align: center; border-bottom: 1px solid rgba(216, 124, 46, 0.1);">
                <h1 style="margin: 0; font-family: 'Cormorant Garamond', 'Georgia', serif; font-size: 24px; font-weight: 600; color: #2C2520;">
                    <?php echo e($course ? $course->title : 'Your courses'); ?>

                </h1>
                <p style="margin: 4px 0 0; font-size: 13px; color: #D87C2E; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em;">Chogyal Rinpoche</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 36px 32px; font-size: 15px; line-height: 1.7; color: #4A4038;">
                <p style="margin: 0 0 16px;"><?php echo e($student->name ? 'Dear ' . $student->name . ',' : 'Hello,'); ?></p>
                <p style="margin: 0 0 16px;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course): ?>
                        Thank you for joining the course. Click the button below to sign in and watch every lesson.
                    <?php else: ?>
                        Click the button below to sign in and watch your courses.
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    No password is needed.
                </p>
                <p style="margin: 0 0 24px; color: #8A7860; font-size: 14px;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course): ?>
                        感谢您购买本课程。点击下方按钮登录即可观看全部课节，无需密码。
                    <?php else: ?>
                        点击下方按钮登录即可观看您的课程，无需密码。
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
                <p style="margin: 0 0 28px; text-align: center;">
                    <a href="<?php echo e($url); ?>" style="display: inline-block; background: #D87C2E; color: #ffffff; font-size: 13px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; text-decoration: none; padding: 14px 28px; border-radius: 12px;">
                        Watch now · 立即观看
                    </a>
                </p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($workbookUrl)): ?>
                    <p style="margin: -12px 0 28px; text-align: center;">
                        <a href="<?php echo e($workbookUrl); ?>" style="display: inline-block; background: #ffffff; color: #C36720; font-size: 13px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; text-decoration: none; padding: 12px 26px; border-radius: 12px; border: 1px solid #D87C2E;">
                            Download <?php echo e($course->workbook_label ?: 'PDF workbook'); ?> · 下载 PDF
                        </a>
                    </p>
                    <p style="margin: 0 0 16px; font-size: 13px; color: #8A7860;">
                        The download link works for 7 days. After that, sign in and download it from the course page.
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <p style="margin: 0 0 8px; font-size: 13px; color: #8A7860;">
                    This link signs you in and works for a limited time. Later, you can always get a new one at
                    <a href="<?php echo e($signInPage ?? route('student.sign-in')); ?>" style="color: #C36720;"><?php echo e($signInPage ?? route('student.sign-in')); ?></a>.
                    Please do not forward this email.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/emails/student-sign-in.blade.php ENDPATH**/ ?>