<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Members</title>

    <link rel="stylesheet" href="{{ asset('CSS/sidebar.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        .trainer-main {
            margin-left: 310px;
            min-height: 100vh;
            padding: 25px;
            background: #f2f4f5;
        }
    </style>
</head>
<body>
    @include('partials.trainer-sidebar')

    <main class="trainer-main">
        <h1>My Members</h1>

        @include('partials.member-table', ['members' => $members])
    </main>
</body>
</html>