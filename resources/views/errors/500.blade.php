<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>ITSM Frontdesk - Server Error</title>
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
				<h1>500</h1>
			</div>
			<h2>Server Error</h2>
			<p>Sorry, it seems there is an error on the System<br>You can try again later or contact the Developer (if you dare)</p>
			<a href="{{ route('home') }}">Let Me Back</a>
		</div>
	</div>
</body>
</html>