<!DOCTYPE html>
<html>
<head>
    <title>Send Certificate Email</title>
</head>
<body>
    <h2>Certificate Email</h2>
    <P> Thank you to particpate in Our  Event</P>
    <!-- Render the PDF template content -->

    <p></p><h1>{{ $title }}</h1>

    <p>{{ $content }}</p>

    <p>
        <a href="{{ route('certificates.download', ['id' => $certificateId]) }}">Download Certificate</a>


    </p>
</body>
</html>
