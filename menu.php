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
    width: 100%;
    height: 60px;              /* chỉnh chiều cao thanh menu tại đây */
    margin: 0;
    padding: 0;
    list-style: none;
}

.nav > li {
    flex: 1 1 0;               /* mỗi mục chia đều chiều rộng */
    height: 100%;
    position: relative;
}

.nav > li > div {
    height: 100%;
}

.menu-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    margin: 0;
    box-sizing: border-box;
    color: white;
}

.nav .sub-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    z-index: 1000;
    max-height: 60vh;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #ccc;
    padding: 0;
    margin: 0;
    list-style: none;
}

.nav > li:hover > div > .sub-menu {
    display: block;
}

.nav .sub-menu a {
    display: block;
    white-space: nowrap;
}

.nav > li:first-child {
    border-right: 1px solid black;
}

/* Ô chứa dropdown */
td.dropdown-cell {
    position: relative;
}

/* Submenu mở xuống dưới nút, khi hover vào ô */
td.dropdown-cell .sub-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: auto;
    min-width: 100%;
    white-space: nowrap;
    z-index: 1000;
    background: #fff;
    border: 1px solid #ccc;
    padding: 0;
    margin: 0;
    list-style: none;
}

td.dropdown-cell:hover .sub-menu {
    display: block;
}

td.dropdown-cell .sub-menu a {
    display: block;
    white-space: nowrap;
}

td.dropdown-cell .sub-menu {
    top: auto;
    bottom: 100%;
}
</style>

<table>
    
    <tr>                
        <td><a class="btn btn-primary menu-link" style="height:60px; padding:0;" href="/">Home Page</a></td>
        <td><a href="/aboutus" class="btn btn-primary menu-link" style="height:60px; padding:0;">About Us</a></td>
        <td class="dropdown-cell">
                    <a class="btn btn-primary menu-link" style="height:60px; padding:0;" href="/brands/index.php">Brands</a>
                    <ul class="sub-menu">
                        <?php foreach ($brands as $row): ?>
                            <li><a class="btn btn-primary" href="/brands/index.php?id=<?php echo $row['id'] ?>"><?php echo $row['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
	</td>
	<td class="dropdown-cell">
                    <a class="btn btn-primary menu-link" style="height:60px; padding:0;" href="/categories/index.php">Range of Cars</a>
                    <ul class="sub-menu">
                        <?php foreach ($categories as $row): ?>
                            <li><a class="btn btn-primary" href="/categories/index.php?id=<?php echo $row['id'] ?>"><?php echo $row['category']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
        </td>

        <td><a href="/preowned" class="btn btn-primary menu-link" style="height:60px; padding:0;">PreOwned Cars</a></td>
        <td><a href="/contactus" class="btn btn-primary menu-link" style="height:60px; padding:0;">Contact Us</a></td>
    </tr>           
</table>