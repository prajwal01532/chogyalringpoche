{{--
    Shared email for website users. Variables:
    $heading, $student, $lines (array of paragraphs, plain text), optional $body (plain text, keeps line breaks),
    optional $greeting (replaces "Dear …"), optional $title (shown under the greeting), optional $hideHeading,
    optional $buttonUrl + $buttonLabel, optional $footer.
--}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $heading }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FAF8F5; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #2C2520;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 16px; border: 1px solid rgba(216, 124, 46, 0.1); overflow: hidden;">
        <tr>
            <td style="background-color: #FAF8F5; padding: 32px; text-align: center; border-bottom: 1px solid rgba(216, 124, 46, 0.1);">
                @if(empty($hideHeading))
                    <h1 style="margin: 0; font-family: 'Cormorant Garamond', 'Georgia', serif; font-size: 24px; font-weight: 600; color: #2C2520;">{{ $heading }}</h1>
                @endif
                <p style="margin: {{ empty($hideHeading) ? '4px' : '0' }} 0 0; font-size: 13px; color: #D87C2E; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em;">Chogyal Rinpoche</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 36px 32px; font-size: 15px; line-height: 1.7; color: #4A4038;">
                <p style="margin: 0 0 16px;">{{ $greeting ?? ($student->name ? 'Dear ' . $student->name . ',' : 'Hello,') }}</p>
                @if(!empty($title))
                    <h2 style="margin: 0 0 14px; font-family: 'Cormorant Garamond', 'Georgia', serif; font-size: 24px; font-weight: 700; line-height: 1.25; color: #2C2520;">{{ $title }}</h2>
                @endif
                @foreach($lines ?? [] as $line)
                    <p style="margin: 0 0 16px;">{{ $line }}</p>
                @endforeach
                @if(!empty($body))
                    <div style="margin: 0 0 24px;">{!! nl2br(e($body)) !!}</div>
                @endif
                @if(!empty($buttonUrl))
                    <p style="margin: 8px 0 28px; text-align: center;">
                        <a href="{{ $buttonUrl }}" style="display: inline-block; background: #D87C2E; color: #ffffff; font-size: 13px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; text-decoration: none; padding: 14px 28px; border-radius: 12px;">{{ $buttonLabel }}</a>
                    </p>
                @endif
                @if(!empty($footer))
                    <p style="margin: 0; font-size: 13px; color: #8A7860;">{{ $footer }}</p>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
