<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        [class*="col-"]{
            width: 100%;
            background-color: #e21212ff;
        }
        @media only screen and (max-width: 600px){
             /* For tablets: */ 
            .col-s-1 { width: 8.33%; } 
            .col-s-2 { width: 16.66%; } 
            .col-s-3 { width: 25%; } 
            .col-s-4 { width: 33.33%; } 
            .col-s-5 { width: 41.66%; } 
            .col-s-6 { width: 50%; } 
            .col-s-7 { width: 58.33%; } 
            .col-s-8 { width: 66.66%; } 
            .col-s-9 { width: 75%; } 
            .col-s-10 { width: 83.33%; } 
            .col-s-11 { width: 91.66%; } 
            .col-s-12 { width: 100%; } 
        }
        @media only screen and (min-width: 768px){
             /* For desktop: */ 
            .col-1 { width: 8.33%; } 
            .col-2 { width: 16.66%; } 
            .col-3 { width: 25%; } 
            .col-4 { width: 33.33%; } 
            .col-5 { width: 41.66%; } 
            .col-6 { width: 50%; } 
            .col-7 { width: 58.33%; } 
            .col-8 { width: 66.66%; } 
            .col-9 { width: 75%; } 
            .col-10 { width: 83.33%; } 
            .col-11 { width: 91.66%; } 
            .col-12 { width: 100%; }
        }


    </style>
</head>

<body>
    <div>
        <div class="col-1 col-s-1">Column 1</div>
        <div class="col-2 col-s-2">Column 2</div>
        <div class="col-3 col-s-3">Column 3</div>
        <div class="col-4 col-s-4">Column 4</div>
        <div class="col-5 col-s-5">Column 5</div>
        <div class="col-6 col-s-6">Column 6</div>
        <div class="col-7 col-s-7">Column 7</div>
        <div class="col-8 col-s-8">Column 8</div>
        <div class="col-9 col-s-9">Column 9</div>
        <div class="col-10 col-s-10">Column 10</div>
        <div class="col-11 col-s-11">Column 11</div>
        <div class="col-12 col-s-12">Column 12</div>

    </div>
</body>
</html>
