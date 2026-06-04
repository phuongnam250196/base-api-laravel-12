<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; line-height: 1.8; color: #333;">
    <p>{{ $mail_address ?? '会員' }} 様</p>

    <p>
        パスワード再設定のご依頼を受け付けました。<br>
        下記のボタンをクリックして、パスワードの再設定を行ってください。
    </p>

    <div style="text-align: center; margin: 32px 0;">
        <a
            href="{{ $resetUrl }}"
            style="
                display: inline-block;
                padding: 12px 32px;
                background-color: #2563eb;
                color: #ffffff;
                text-decoration: none;
                border-radius: 6px;
                font-weight: bold;
            "
        >
            パスワードを再設定する
        </a>
    </div>

    <p>
        ボタンが利用できない場合は、以下のURLをブラウザに貼り付けてアクセスしてください。
    </p>

    <p style="word-break: break-all;">
        <a href="{{ $resetUrl }}">
            {{ $resetUrl }}
        </a>
    </p>

    <p>
        ※このリンクの有効期限は <strong>{{ $expiredMinutes ?? 15 }}分</strong> です。<br>
        ※このメールに心当たりがない場合は、本メールを破棄してください。
    </p>

    <hr style="margin: 24px 0;">

    <p style="font-size: 12px; color: #666;">
        本メールは送信専用です。<br>
        このメールに返信いただいても回答できませんのでご了承ください。
    </p>
</body>
</html>
