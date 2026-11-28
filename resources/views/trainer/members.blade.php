<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Members</title>

    <link rel="stylesheet" href="{{ asset('CSS/sidebar.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
    
    @include('partials.trainer-sidebar')

<main class="trainer-main">
    @include('partials.member-table', ['members' => $members])
</main>
</body>
</html>