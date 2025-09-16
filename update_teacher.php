$('.update_teacher').click(function(){
    _conf("Are you sure to update this Teacher?","update_teacher",[$(this).attr('data-id')])
})

function update_teacher($id){
    start_load()
    $.ajax({
        url:'ajax.php?action=update_teacher',
        method:'POST',
        data:{id:$id},
        success:function(resp){
            if(resp==1){
                alert_toast("Teacher successfully updated",'success')
                setTimeout(function(){
                    location.reload()
                },1500)
            }
        }
    })
}
