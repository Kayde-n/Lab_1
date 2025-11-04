<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box; 
        }
        #header{
            border: 2px solid black;
            color: white;
            height: 100px;
            width: 900px;
            background-color: #FF99CC;
            display: flex;
            justify-content: center; /* horizontal */
            align-items: center; /* vertical */

        }
        #menu{
            border: 2px solid black;
            color: white;
            height: 50px;
            width: 900px;
            margin-bottom : 10px;
            margin-top : 10px;
            background-color:  #CCFF99;
            display: flex;
            justify-content: center; /* horizontal */
            align-items: center; /* vertical */


        }
        #content1{
            border: 2px solid black;
            color: white;
            display: flex;
            justify-content: center; /* horizontal */
            align-items: center; /* vertical */
            
            height: 450px;
            width: 450px;
            background-color: #FFCC66;
            margin-right : 10px;
            border-radius: 25px;
            float: left;
        }
        #content2{
            border: 2px solid black;
            color: white;
            display: flex;
            justify-content: center; /* horizontal */
            align-items: center; /* vertical */
            height: 450px;
            width: 450px;
            background-color:  #CC99FF;
            border-radius: 25px;
            float: right;
        }
        #wrapper{
            width: 910px;
            margin: auto; /*centering the div*/
           
        }


    </style>
</head>
<body>
   
    <div id = "wrapper">
        <div id="header">This is header</div> 
        <div id="menu">This is menu</div> 
        <div id="content1">Content 1</div> 
        <div id="content2">Content 2</div> 
    </div>
     
</body>
</html>