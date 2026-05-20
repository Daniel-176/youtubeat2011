<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>YouTube - Broadcast Yourself.</title>

    <meta name="description" content="YouTube is a place to discover, watch, upload and share videos.">
    <meta name="keywords" content="video, free, simple, search, find, discover, watch, engage, share, sharing, upload, entertainment">

    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

    <link id="www-core-css" rel="stylesheet" href="css/www-core.css">

    <script id="www-core-js" src="js/www-core.js"></script>

    <script>
    var yt = yt || {};
    yt.timing = yt.timing || {};
    yt.timing.tick = function(label, opt_time) {
        var timer = yt.timing['timer'] || {};
        if(opt_time) {
            timer[label] = opt_time;
        } else {
            timer[label] = new Date().getTime();
        }
        yt.timing['timer'] = timer;
    };
    yt.timing.tick('start');
    </script>
</head>
<body id="" class="date-20110627 en_US ltr" dir="ltr">