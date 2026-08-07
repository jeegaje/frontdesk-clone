<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>ITSM Frontdesk - Not Found</title>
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
				<h1>404</h1>
			</div>
			<h2>Not Found</h2>
			<p>What are you looking for?<br>If you feel lost, I will bring you back to the right path</p>
			<a href="{{ route('home') }}">Bring Me Back</a>
		</div>
	</div>
</body>
</html>