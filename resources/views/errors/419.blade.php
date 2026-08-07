<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>ITSM Frontdesk - Expired</title>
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
				<h1>419</h1>
			</div>
			<h2>Page Expired</h2>
			<p>There is something odd with your request<br>Back to previous step and try sending the request again</p>
			<a href="{{ route('home') }}">Ok, Go Back</a>
		</div>
	</div>
</body>
</html>