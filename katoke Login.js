$(document).ready(function(){
    $('#login').click(function(){
        var username=$('#username').val();
        var password=$('#password').val();
        $.post("katoke login processing.php",{
            username:username,
            password:password
        },function(data,status){
           // console.log(data)
           var returned=JSON.parse(data);
           if(returned.success=="Login Succssfully"){
            window.location.href="katoke home.php";
           }
           else{
            window.location.href="katoke login.php";
           }
        })
    })
})