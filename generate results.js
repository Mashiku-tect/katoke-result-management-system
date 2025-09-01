$(document).ready(function(){
    $('#generate').click(function(){
      var selectedOption=$('#dropdownOptions').val()
      var openingdate=$('#dateInput').val()
      var semester=$('#semesters').val()
      $.post("generate results processing.php",{
        Year:selectedOption,
        openingdate:openingdate,
        muhula:semester
      },function(data,status){
        console.log(data)
      window.location.href="create pdf results.php";
      })
    })

})