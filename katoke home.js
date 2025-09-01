$(document).ready(function(){
    $('#upload').click(function(){
        var year=$('#Years').val()
        var subject=$('#subjects').val()
        var semester=$('#semesters').val()
        
      $.post("check teacher permission.php",{
        year:year,
        subject:subject,
        semester:semester
      
      },function(data,status){
        var returned=JSON.parse(data)
        if(returned.granted=="granted"){
            window.location.href="insert excel data.php";
        }
        else if(returned.denied=="denied"){
            var permission="Seems You Don't have Permission for this Subject!!"
            Swal.fire({
                type:'Success',
                title:permission,
                
            })
        }
        else{
            Swal.fire({
                type:'Success',
                title:"Some Errors Occured",
                
            })

        }
        console.log(data)
      })
        
    })
})