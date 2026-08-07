<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>ITSM Frontdesk - Forbidden</title>
	<link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
	<link rel="stylesheet" href="{{ asset('src/css/errors.css') }}">
</head>

<body>
	<div id="error">
		<div class="error-bg">
			<div></div>
			<div></div>
			<div></div>
			<div></div>
			<div></div>
			<div></div>
			<div></div>
			<div></div>
			<div></div>
		</div>
		<div class="error">
			<div class="error-title">
				<h1>403</h1>
			</div>
			<h2>Forbidden</h2>
			<p>You should not be here!<br>Please return to where you supposed to be or this page will explode</p>
			<a href="{{ route('home') }}">Ok, Got it</a>
		</div>
	</div>
</body>
</html>