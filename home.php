<?php 
require_once 'layouts/header.php';
?>


    <section id="page-header" style="background-image: linear-gradient( rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4) ),url('admin/img/home.png'); ">
        <h1>TINCO HK</h1>
        <br>
        <h2>At Tinco, we strive hard to bring you solutions!</h2>
    </section>

    <section class="section-container about-container">
        <div class="about-header">
            <div>
                
                <h2 class="section-header">Leading Provider of Automation Products</h2>
            </div>
            <p class="section-description">
                We pride ourselves as the pioneer in introducing automation products and concepts to our broad customer base in China, which includes textiles, plastics, machine tools, household appliances and manufacturers in general. Our-hard earned reputation as a solution provider to customers' automation challenges helps open more doors in new industries and markets.
            </p>
        </div>
        <div class="about-grid">
            <div class="about-card" style=" ">
                <h4>Line Seiki</h4>
            </div>
            <div class="about-card">
                <h4>Tempil</h4>
            </div>
            <div class="about-card">
                <h4>Markal</h4>
            </div>
        </div>
       
    </section>

    <section class="section-container info-container">
        <div class="info-image">
            <img src="admin/img/our-company.png">
        </div>
        <div class="info-content">
            <h2 class="section-header">Our Company</h2>
            <p class="section-description">
            Capitalizing on the management team's vast experiences in industrial distribution and exports, Tinco maintains two major business sectors.
            </p>
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-header">
                        <h4>Background</h4>
                        <span><i class="fa-solid fa-sort-down"></i></span>
                    </div>
                    <div class="info-description">
                    Formerly the Machinery & Export Division of a multi national company, Tinco was incorporated in 1994 through a management buy out. With a team of over 30 professionals and offices in strategic locations in Hong Kong and China, Tinco is well positioned to provide the best possible products and services to its customers, suppliers and other stakeholders.
                    </div>
                </div>
                <div class="info-card">
                    <div class="info-header">
                        <h4>Distribution</h4>
                        <span><i class="fa-solid fa-sort-down"></i></span>
                    </div>
                    <div class="info-description">
                    Over the years, Tinco has established highly effective distribution networks in Hong Kong and Southern China for various lines of quality industrial products. (Please refer to our product guide for more details). A lot of effort has recently been put into developing the market in Eastern and Northern China. Whether it is promoting to a key account demanding professional engineering advice or setting up a dedicated dealer network for general industrial supplies, our sales professionals feel equally at home.                    
                    </div>
                </div>
                 <div class="info-card">
                    <div class="info-header">
                        <h4>Sourcing And Export</h4>
                        <span><i class="fa-solid fa-sort-down"></i></span>
                    </div>
                    <div class="info-description">
                    Long before China became "The World's Factory", Tinco has been exporting many of its products to customers in Australia, New Zealand, Canada and the USA. Major products include builder hardware, plumbing fixtures, electrical appliance and sporting goods. In addition standard sourcing, we often provide quality inspection, logistics and concept- to-finish services.                    
                    </div>
                </div>
            </div>
        </div>
        
    </section>

    <section class="section-container featured-container">
        <h2 class="section-header">Featured Products</h2>
        <div class="featured-grid">
        
            <div class="featured-card">
                <a href="singleProduct.php?id=2">
                    <img src="admin/img/line/preset.png">
                    <p>Electronic Preset Counter G48 series</p>
                </a>
            </div>
            <div class="featured-card">
                <a href="singleProduct.php?id=3">               
                    <img src="admin/img/line/length.png">               
                    <p>Electromagnetic Counter MCF series</p>
                </a>
            </div>
            <div class="featured-card">
                <a href="singleProduct.php?id=11">                
                    <img src="admin/img/markal/ht.png">               
                    <p>Pro Line HT</p>
                </a>
            </div>
            <div class="featured-card">
                <a href="singleProduct.php?id=5">
                    <img src="admin/img/tempil/tempilstik.png">                
                    <p>Tempilstik Temperature Indicator</p>
                </a>
            </div>
        </div>
        
    </section>
 
    <?php require_once 'layouts/footer.html'?>
</body>

</html>