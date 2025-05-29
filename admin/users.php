<?php

require_once 'sidemenu.php';

?>

        <main>
            <div class="recent-orders">

            <div class="products-header">
                <h2>Users</h2>

                <div class="displayMessage" style="color:green"></div>
                   
            </div>  
            <form action="">
                <div class="search">
                    <i class="search-icon fa-solid fa-magnifying-glass"></i>
                    <input class="search-input" type="search" name="" id="searchInput" placeholder="Search">
                </div>
            </form>
                <table>
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Admin</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody id="table_body">
                       
                       
                    </tbody>
                      
                </table>
            </div>        
        </main>


</body>
</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
      

    //function to get users from database and create a table
    function getUserRow(user){
        var userRow="";
        if(user){
          userRow = `
            <tr>
                 <td>${user.id}</td>
                 <td>${user.firstName} ${user.lastName}</td>
                 <td>${user.email}</td>
                 <td>${user.is_admin == 1 ? 'Yes' : 'No'}</td>
                 <td><a href='#' data-id="${user.id}" class="deleteUser" action="deleteUser">Delete</a></td>
            </tr>` ;
        }
        return userRow;
    }



     //get users and call above function to create tables
     function getUsers(){
            $.ajax({
                url:"/github/website/classes/ajax_user.class.php",
                type: "GET",
                dataType: "json",
                data: {action: 'getAllUsers'},
                beforeSend: function(){
                    console.log("Wait...fetching users");
                },
                success: function(rows){
                    console.log(rows);
                    if(rows.users){
                        var userslist="";
                        $.each(rows.users, function(index, user){
                            userslist += getUserRow(user);
                        });
                        $("#table_body").html(userslist);
                    }
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("Raw Response:", request.responseText);
                }
                   
    
            })
        }

    //onclick event for delete 
    $(document).on("click", "a.deleteUser", function(e){
        e.preventDefault();
        var uid = $(this).data("id");
        if(confirm("Are you sure you want to delete this user?")){
            $.ajax({
                //sends data to this file, and data is sent back from there
                url:"/github/website/classes/ajax_user.class.php", 
                type: "GET",
                dataType: "json",
                data: {id:uid, action:"deleteUser"},
                beforeSend: function(){
                    console.log("Waiting");
                },
                success:function(res){
                    if(res.delete==1){
                        $(".displayMessage").html("User deleted successfully").fadeIn().delay(3000).fadeOut();
                        getUsers();
                        console.log("done");
                    }
                },
                //log errors
                error: function(request, error){
                    console.log(arguments);
                    console.log("ajax error" + error);
                }
            })
        }
    })

    //search user
    $(document).on("keyup", "#searchInput", function(){
        const searchText=$(this).val();
        if(searchText.length>0){
            $.ajax({
                url:"/github/website/classes/ajax_user.class.php",
                type: "GET",
                dataType: "json",
                data: {searchQuery:searchText, action:"searchUser"},
                success:function(users){
                    var usersList="";
                    $.each(users, function(index, user){
                        //get the value of the userslist use a foreach loop to display rows 
                        usersList+=getUserRow(user);
                    });
                    //display the table
                    $("#table_body").html(usersList);
                },
                error: function(request, error){
                    console.log(arguments);
                    console.log("ajax error" + error);
                }
            })
        }else{
            //if search is empty reload the table
            getUsers();
        }
    })

    getUsers();

</script> 


