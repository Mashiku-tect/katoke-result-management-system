$(document).ready(function(){
    $('#button').click(function(){
        var ID=$('#reg_no').val();
        var firstname=$('#firstname').val();
        var lastname=$('#lastname').val();
        var subject=$('#subject').val();
        var Year=$('#Year').val();
        $.post("katoke register courses.php",{
            ID:ID,
            firstname:firstname,
            lastname:lastname,
            subject:subject,
            Year:Year
        },function(data,status){
            //console.log(data)
            var returned=JSON.parse(data);
            if(returned.success=="User Succssfully Registered"){
                Swal.fire({
                    type:'Success',
                    title:'Registered Successfully',
                    
                })
            }
            else{
                Swal.fire({
                    type:'Success',
                    title:'Some Erros Occured',
                    
                })
            }

        })
    })
})