<?php
    session_start();
    if(!isset($_SESSION['userdata'])){
        header('location: ../');
       
    }
  $userdata = $_SESSION ['userdata'];
  $groupsdata =$_SESSION['groupsdata'];

if($_SESSION ['userdata']['status']==0){
    $status = '<b style="color:red" >NOT VOTED </b>';
}
else{
    $status = '<b style ="color:green">VOTED</b>';

}
?>


<html>
<head>
    <title>Online Voting System - Dashboard</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
</head>
<body>

<style>
   #backbtn{
     padding: 10px;
     border-radius: 5px ; 
     background-color: blue;
     color: aliceblue;
     float : left ;
     margin :10px;
   } 
   #logoutbtn{
    padding: 10px;
     border-radius: 5px ; 
     background-color: blue;
     color: aliceblue;
     float : right;
     margin :10px;

   }

    #Profile{
      background-color: white ;
      width: 30%;
      padding : 25px;
      float : left
   }

   #Party{
    background-color: white ;
      width: 55%;
      padding : 25px;
      float : right
   }
   #votebtn{
    padding: 10px;
     border-radius: 5px ; 
     background-color: blue;
     color: aliceblue;
   }
#mainsection{
    padding :10px
}

</style>

<div id="mainsection">
    <center>
    <div id="headerSection">
        <a href="../"><button id="backbtn">Back</button></a>
        <a href="logout.php"><button id="logoutbtn">Logout</button></a>
        <h1>Online Voting System</h1>
    </div>
</center>
<hr>
     <div id="Profile">
        <center>
     <img src="../uploads/<?php  echo   $userdata['image'] ?>" height="100" width="100"><br>
     </center>
     <br><br>
        <b>NAME:</b> <?php echo $userdata['name'] ?> <br><br>
        <b>MOBILE:</b><?php echo $userdata['mobile']?><br><br>
        <b>ADDRESS:</b><?php echo $userdata['address']?><br><br>
        <b>STATUS:</b><?php echo $status?><br><br>
    </div>

    <div id="Party">
         <?php
         if($_SESSION['groupsdata']) {
             for($i=0; $i<count($groupsdata); $i++){
                 ?>
                  <div>
                    <img style ="float:right" src="../uploads/<?php echo $groupsdata[$i]['image']?>" height="100" width="100"><br>
                    <b>PARTY NAME:</b><?php echo $groupsdata[$i]['name']?><br><br>
                    <b>VOTES:</b><?php echo  $groupsdata[$i]['votes']?><br><br><br>
                    <form  action ="../api/vote.php" method ="POST">
                        <input type="hidden" name="votes" value="<?php echo $groupsdata[$i]['votes'] ?>">
<input type="hidden" name="gid" value="<?php echo $groupsdata[$i]['id'] ?>">

                       <?php
    if ($_SESSION['userdata']['status'] == 0) {
        // active vote button
        ?>
        <input type="submit" name="votebtn" value="Vote" id="votebtn">
        <?php
    } else {
        // disabled vote button
        ?>
        <input type="button" value="VOTED" disabled style="background: grey;">
        <?php
    }
    ?>

                        

                         
             </form>
                  </div>
                  <hr>
                 <?php
             }
         }
         
         ?>


    </div>
</div>

    

</body>
</html>
