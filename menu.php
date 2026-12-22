<style>
    table
    {
        width:55%;
    }
    table,tr,td{
        border: 1px solid black;
    }
    .minitable{
        width:100%;	
    }
    .bigphoto{
        width:50%;
        text-align: center;
    }
    .test2{
        text-align: right;
        border-color: white;
    }

    .test{
        border-color:white;
    }

    .selling{
        text-align:center;
    }

    .price{
        color:green;

    }

    #footer{
        text-align:center;
        border-collapse: collapse;
        width:100%;
    }

    .header{
        background-color: white;
    }

    .rowdetail
    {
        text-align:left;
    }
/* ===== MENU ===== */
.nav {
    display: flex;
    justify-content: center;   /* căn giữa cả thanh menu */
flex-direction: row; 
flex-wrap: wrap;
    gap: 12px;
    width: 100%;
    list-style: none;
    margin: 0;
    padding: 0;
    text-align: center;
}

.nav > div {
display: block;
    position: relative;
    flex: 0 0 auto;            /* không co giãn, không chiếm hết hàng */
}

.menu-link {
    display: inline-block;
    width: auto;
    min-width: 160px;
    text-align: center;
}

.nav .sub-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    z-index: 1000;
    min-width: 100%;
    max-height: 60vh;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #ccc;
    padding: 10px 0 0 0;
    margin: 0;
    list-style: none;
}

.nav > div:hover .sub-menu {
    display: block;
}

.nav .sub-menu li {
    display: block;
    width: 100%;
}

.nav .sub-menu a {
    display: block;
    white-space: nowrap;
}

/* Mở submenu lên trên, chỉ dùng cho menu ở cuối trang */
.nav.menu-up .sub-menu {
    top: auto;
    bottom: 100%;
}
</style>

<table>
    
    <tr>                
        <td><a class="btn btn-primary" href="/" id="menu">Home Page</a></td>
        <td><a href="/aboutus" class="btn btn-primary" id="menu">About Us</a></td>
        <td>
            <ul class="nav menu-up">
                <li class="dropdown">
		<div>
                    <a class="btn btn-primary menu-link" style="color:white;" id="menu" href="/brands/index.php">Brands</a>
                    <ul class="sub-menu">
                        <?php foreach ($brands as $row): ?>
                            <li><a class="btn btn-primary" href="/brands/index.php?id=<?php echo $row['id'] ?>"><?php echo $row['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
		</div>
                </li>
         <li class="dropdown">
		<div>
                    <a class="btn btn-primary menu-link" style="color:white;" id="menu" href="/categories/index.php">Range of Cars</a>
                    <ul class="sub-menu">
                        <?php foreach ($categories as $row): ?>
                            <li><a class="btn btn-primary" href="/categories/index.php?id=<?php echo $row['id'] ?>"><?php echo $row['category']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
 		</div>
                </li>
            </ul>
        </td>

        <td><a href="/preowned" class="btn btn-primary" id="menu">PreOwned Cars</a></td>
        <td><a href="/contactus" class="btn btn-primary" id="menu">Contact Us</a></td>
    </tr>           
</table>