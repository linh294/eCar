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
    flex-direction: row;
    justify-content: center;
    flex-wrap: nowrap;
    gap: 12px;
width: 100%;
height: 100%;
    list-style: none;
    margin: 0;
    padding: 0;
}

.nav > li {
    position: relative;        /* sub-menu định vị theo mục này */
    flex: 1 1 0;               /* mỗi mục chia đều chiều rộng */
    display: flex;
    height: 100%;
}

.nav > li > div {
    position: relative;
flex: 1 1 auto;
    display: flex;
    height: 100%;
}

.menu-link {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 1 1 auto;
    width: 100%;
    height: 100%;
    margin: 0;
    box-sizing: border-box;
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

/* Hover vào li (cha) thì hiện submenu */
.nav > li:hover > div > .sub-menu {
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
</style>

<table>
    
    <tr>                
        <td><a class="btn btn-primary" href="/" id="menu">Home Page</a></td>
        <td><a href="/aboutus" class="btn btn-primary" id="menu">About Us</a></td>
        <td>
	<div style="width:100%; text-align:center;">
            <ul class="nav">
                <li>
		<div>
                    <a class="btn btn-primary menu-link" style="color:white;" id="menu" href="/brands/index.php">Brands</a>
                    <ul class="sub-menu">
                        <?php foreach ($brands as $row): ?>
                            <li><a class="btn btn-primary" href="/brands/index.php?id=<?php echo $row['id'] ?>"><?php echo $row['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
		</div>
                </li>
         <li>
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
	</div>
        </td>

        <td><a href="/preowned" class="btn btn-primary" id="menu">PreOwned Cars</a></td>
        <td><a href="/contactus" class="btn btn-primary" id="menu">Contact Us</a></td>
    </tr>           
</table>