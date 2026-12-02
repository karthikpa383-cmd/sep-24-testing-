<?php /* Template Name: Page NA Magic Submission */ ?>

<?php //get_header(); ?>

<!-- magic submission starts global content  -->
<?php
global $post;
if( $post->ID == 14) { ?>
<?php include "naheader.php" ?>

<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic.css?load=68" rel="stylesheet">
<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic-sub.css?ls=8" rel="stylesheet">
<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic-sub-2.css?qs=3" rel="stylesheet">
<style>
	.we-love-section .heading h1, section.transform-your-business h2, .transforms-section .heading h2, .block-section .magic-content h2, .work-content h2, section.accelerate-underwriting-sec h3, .analyst-section .heading h2, section.want-to-learmore .inner-more-cnt h3, .ready-section .heading h2 {
		color: #21552F !important;
		font-weight: 400 !important;
	}
	.page-id-14 .analyst-section .heading h2 {
		
	}
		.we-love-section .heading h1{
		color: #fff !important;
		font-weight: 400 !important;
	}
	
	.ready-section .para p{
		text-align: left;
	}
	section.value-driven-sec .row.value-cnt {
		margin-bottom: 0rem;
	}
	section.want-to-learmore .inner-more-cnt p{
		text-align: left;
	}
	.lesstime-wrapper .row.competitive-edge .magic-art{
		height: 28rem;
	}
	.transforms-section h3.pro-tit{
		font-size: 1.15rem;
		color: #000 !important;
	}
	.Endless-details .endless-image img{
		height:5rem !important;
	}
	.col-sm-4.col-md-2.col-xs-6.progress-percent {
		width: 19.5%;

	}
	.we-love-section .banner-btn .banner-button:hover{
		color:#fff !important;
	}
	.howworks-circle .container.work-section{
		width: 100% !important;
	}

	.we-love-section .para p{
		color: #fff!important;
		margin-bottom: 2rem;
	}
	.circle_story_item li h3 {
		padding: 0 1.5rem;
	}
	.circle_story_item._the_circle_story_content li.circle_story_4 h3 {
		padding-right: 3rem;
	}
	.analyst-section .heading h2:nth-child(1) {
		display: block;
	}
	section.analyst-section.accelerate-your-underwriting {
		padding: 0;
	}
	.ready-section .heading h2 {
		margin: 0;
	}
	.analyst-section .heading h2 {
		font-weight: 500;
	}
	.outer_circle ul li{
		z-index: 99;
	}
	.heading {
		text-align: center;
	}
	.progress {
		margin-bottom: 0;
	}
	section.value-driven-sec img {
		width: 80%;
	}
	/* 	.lesstime-wrapper .inner-image-2 img {
	margin: -7.5rem auto 0;
	} */
	/* 	.bottom-cnt {
	position: relative;
	top: -15rem;
	} */
	.row.competitive-edge p {
		width: 80%;
		margin: 0 auto;
	}
	.transforms-section .progress {
		width: 14rem;
	}
	.col-sm-4.col-md-4.col-xs-6.progress-percent {
		width: 16%;
	}
	.we-love-section .left-content {
		margin-top:0rem;
	}
	.we-love-section .image img {
		height: auto;
	}
	.page-id-14 .we-love-section .image img {
		margin-top: 3.25rem;
	}
	.inner_circle.inner-icon img {
		top: 6rem;
		left: 6.5rem;
		width: 60%;
	}
	.we-love-section {
		margin-top:6.2rem !important;
	}
	.propg-ban-vid iframe {
		height: 23rem;
		width: 100%;
	}
	section.we-love-section.banner-section .container {
    display: flex;
    flex-direction: row;
    align-items: center;
    min-height: 32.8rem;
}
	
	
	@media(max-width: 991px){
		
		.col-sm-4.col-md-2.col-xs-6.progress-percent {
			width: 33.3%;
		}
	}
	@media(max-width: 767px){
		.na-entire-magic-pg section.we-love-section {
        margin-top: 7rem !important;
    }
		.bottom-cnt {
			position: relative;
			top: 0;
		}
		.lesstime-wrapper .inner-image img {
			margin: 3.5rem auto 0;
		}
		.na-entire-magic-pg section.we-love-section{
			padding-left:0 !important;
		}
		.propg-ban-vid iframe {
			height: 16rem;
			width: 100%;
		}
	}
	
</style>
<div class="na-entire-magic-pg">
	<!-- we love section starts -->
	<!--Banner section start-->
	<?php if( have_rows('banner_section') ): ?>
	<?php while( have_rows('banner_section') ): the_row();
					  // vars
					  $heading = get_sub_field('heading');
					  $paragraph = get_sub_field('paragraph');
					  $image = get_sub_field('banner_image');
					  $btnlink = get_sub_field('banner_button_1');
					  $btnlink2 = get_sub_field('banner_button_2');
	?>
	<section class="we-love-section banner-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="left-content">
						<div class="heading">
							<h1><?php echo $heading; ?></h1>
						</div>
						<div class="para">
							<?php echo $paragraph; ?>
						</div>
						<div class="banner-btn">
							<a class="banner-button" href="<?php echo $btnlink; ?>" >Request a demo</a> <!-- id="request-demo-magic" -->
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="image propg-ban-vid">
						<!--<picture>
							<source media="(max-width:767px)" srcset="<?php //echo $image['url']; ?>">
							<img src="<?php //echo $image['url']; ?>" alt="<?php //echo $image['alt']; ?>" title="<?php //echo $image['title']; ?>">
						</picture>-->
						<iframe width="779" height="438" src="https://www.youtube.com/embed/BX5Aw64ixO4?si=QtYC9BYidYwY5vFV" title="Magic Submission Overview" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endwhile; ?>
	<?php endif; ?>
	<!-- we love section ends -->

	<!-- Transform your business satrt -->
	<?php if( have_rows('transform_your_business_section') ): ?>
	<?php while( have_rows('transform_your_business_section') ): the_row();
					  // vars
					  $heading = get_sub_field('heading');

	?>
	<section class="transform-your-business">
		<div class="container">
			<div class="row">
				<h2 class="text-center"><?php echo $heading; ?></h2>
				<div class="inner-cnt">
					<?php if( have_rows('inner_page_content') ): ?>
					<?php while( have_rows('inner_page_content') ): the_row();
					  // vars
					  $ncount = get_sub_field('number_count');
					  $title = get_sub_field('title');
					  $list1 = get_sub_field('list_1');
					  $list2 = get_sub_field('list_2');
					  $list3 = get_sub_field('list_3');

					?>   
					<!--1st Box -->
					<div class="col-xs-12 col-sm-4 col-md-4 box-cnt">
						<div class="img-sec">
							<img src="/wp-content/uploads/2024/08/hexagon-one-1.png" alt="Submission Reviewed" title="Submission Reviewed" class="img-responsive" fetchpriority="high" loading="eager" width="240" height="262">
							<div class="process-bar">
								<span class="in-val"><?php echo $ncount; ?></span>
								<h3 class="pro-tit"><?php echo $title; ?></h3>
							</div>
						</div>
						<ul>
							<li><?php echo $list1; ?></li>
							<li><?php echo $list2; ?></li>
							<?php
					  if(!empty($list3))
					  { ?>
							<li><?php echo $list3; ?></li>
							<?php } ?>
						</ul>
					</div>
					<?php endwhile; ?>
					<?php endif; ?>
				</div>


			</div>
		</div>
	</section>
	<?php endwhile; ?>
	<?php endif; ?>
	<!-- Transform your business End -->


	<!-- transforms section starts -->
	<?php if( have_rows('intake_routing') ): ?>
	<?php while( have_rows('intake_routing') ): the_row();
					  // vars
					  $heading = get_sub_field('heading');
					  $sub_heading = get_sub_field('sub_heading');

	?>
	<section class="transforms-section">
		<div class="container">
			<div class="heading">
				<h2><?php echo $heading; ?></h2>
				<p>
					<?php echo $sub_heading; ?>
				</p>
			</div>
			<div class="row">
				<!-- loop start -->
				<div class="prog-bar-new">   
					<?php //if( have_rows('inner_page_content') ): ?>
					<?php //while( have_rows('inner_page_content') ): the_row();
					  // vars
					  //$ncount = get_sub_field('number_count');
					  //$title = get_sub_field('title');
					?>  
					<!--<div class="col-sm-4 col-md-4 col-xs-6 progress-percent">
<div class="progress">
<div class="progress-value">
<div>
<span class="in-val"><?php //echo $ncount; ?></span>
</div>
</div>
</div>
<h3 class="pro-tit"><?php //echo $title; ?></h3>
</div>-->
					<div class="col-sm-4 col-md-4 col-xs-6 progress-percent">
						<div class="progress">
							<div class="progress-value">
								<div>
									<span class="in-val1" data-target="500">0</span><small>+</small>
								</div>
							</div>
						</div>
						<h3 class="pro-tit">Document<br>Types</h3>
					</div>
					<div class="col-sm-4 col-md-4 col-xs-6 progress-percent">
						<div class="progress">
							<div class="progress-value">
								<div>
									<span class="in-val1" data-target="97.5">0</span><small>%</small>
								</div>
							</div>
						</div>
						<h3 class="pro-tit">extraction<br>accuracy</h3>
					</div>
					<div class="col-sm-4 col-md-4 col-xs-6 progress-percent">
						<div class="progress">
							<div class="progress-value">
								<div>
									<span class="in-val1" data-target="150">0</span><small>+</small>
								</div>
							</div>
						</div>
						<h3 class="pro-tit">Ready to<br> use insights
</h3>
					</div>
					<div class="col-sm-4 col-md-4 col-xs-6 progress-percent">
						<div class="progress">
							<div class="progress-value">
								<div>
									<span class="in-val1" data-target="87">0</span><small>%</small>
								</div>
							</div>
						</div>
						<h3 class="pro-tit"> faster<br>intake</h3>
					</div>
					<div class="col-sm-4 col-md-4 col-xs-6 progress-percent">
						<div class="progress">
							<div class="progress-value">
								<div>
									<span class="in-val1" data-target="50">&gt;0</span><small>%</small><small>+</small>
								</div>
							</div>
						</div>
						<h3 class="pro-tit">lower<br>cost</h3>
					</div>

					<?php //endwhile; ?>
					<?php //endif; ?>
				</div>

				<!-- loop ends -->
			</div>  
			<p style="text-align:center;margin-top:2rem;">The numbers presented represent the benefits that our customers have experienced; your results may differ.</p>
		</div>
	</section>
	<!-- transforms section starts -->

   <!-- Loss Run extract section starts -->
<!-- 	<section class="commercial-lines-section loss-extract" id="ra-fd5" style="display:none">
		<div class="container">
			<div class="row start-stone-cnt flex">
				<div class="col-sm-8 col-md-8 col-lg-8">
					<div class="leading-commercial">
						<h2>Magic Submission can <span>extract Loss Runs</span> from documents in <span>any format</span>, achieving over <span>95% accuracy</span>, all without manual intervention and <span>in minutes</span>.
						</h2>
					</div>
				</div>
				<div class="col-sm-4 col-md-4 col-lg-4">
					<div class="learn-starstone text-center" id="ra-f5-req">
						<a class="banner-button" href="https://www.intellectai.com/magic-submission/loss-run-extraction-technology/">Learn more</a>
					</div>
				</div>
			</div>
		</div>
	</section> -->
	<!-- Loss Run extract section end -->

	<style>
		#ra-fd5 .row.start-stone-cnt.flex {
		display: flex;
		align-items: center;
		justify-content: center;
		}
		#ra-fd5 .leading-commercial h2 {
		text-align: left;
		color: #000 !important;
		width: 100%;		
		font-size: 2.05rem;
		line-height: 1.3;
        }
		#ra-fd5 #ra-f5-req a {
		background: #12341D !important;
		color: #fff !important;
        }
		#ra-fd5 {    
        background: #DCA972 !important;
        }
		#ra-fd5 #ra-f5-req a:hover {
    background: #478159 !important;
    color: #fff !important;
}
		.page-id-14 .loss-extract h2{
			font-weight:300!important
		}
		.page-id-14 .loss-extract h2 span{
			font-weight:500!important
		}
		@media(max-width:767px){

		section.commercial-lines-section h2 {			
			font-size: 2rem !important;	
			text-align: center !important;	
			margin-bottom: 4rem;
		}
		#ra-fd5 .row.start-stone-cnt.flex {
			display: block;
		}
		#ra-fd5 {		
		padding-bottom: 4rem!important;
	    }

		}
	</style>

	<!-- Start -->
	<section class="value-driven-sec">
		<div class="container">      
			<?php if( have_rows('li_cnt') ): ?>
			<?php while( have_rows('li_cnt') ): the_row();
					  // vars
					  $li_right_head = get_sub_field('li_right_head');
					  $li_left_head = get_sub_field('li_left_head');
					  $li_cnt_right = get_sub_field('li_cnt_right');
					  $li_img_right = get_sub_field('li_img_right');
					  $li_cnt_left = get_sub_field('li_cnt_left');
					  $li_img_left = get_sub_field('li_img_left');
			?>
			<div class="row value-cnt">
				<div class="col-xs-12 col-sm-6 col-md-6 pull-right">
					<img src="<?php echo $li_img_right['url']; ?>" alt="<?php echo $li_img_right['alt']; ?>" title="<?php echo $li_img_right['title']; ?>" class="img-responsive" width="421" height="311" fetchpriority="auto" loading="lazy">
				</div>
				<div class="col-xs-12 col-sm-6 col-md-6">
					<h3>
						<?php echo $li_right_head; ?>
					</h3>
					<?php echo $li_cnt_right; ?>
				</div>

			</div>
			<div class="row value-cnt">
				<div class="col-xs-12 col-sm-6 col-md-6">
					<img src="<?php echo $li_img_left['url']; ?>" alt="<?php echo $li_img_left['alt']; ?>" title="<?php echo $li_img_left['title']; ?>" class="img-responsive"  width="328" height="323" fetchpriority="auto" loading="lazy">
				</div>
				<div class="col-xs-12 col-sm-6 col-md-6 pdl-0">
					<h3>
						<?php echo $li_left_head; ?>
					</h3>
					<?php echo $li_cnt_left; ?>
				</div>
			</div>
			<?php endwhile; ?>
			<?php endif; ?>
		</div>
	</section>
	<?php endwhile; ?>
	<?php endif; ?>
	<!-- End -->


	<!-- magic formula section starts -->
	<?php if( have_rows('our_approach_to_data_section') ): ?>
	<?php while( have_rows('our_approach_to_data_section') ): the_row();
					  // vars
					  $heading = get_sub_field('heading');
					  $paragraph = get_sub_field('paragraph');
					  $subheading = get_sub_field('sub_heading');
					  $sec_top_banner = get_sub_field('sec_top_banner');
					  $sec_topmobile_banner = get_sub_field('sec_topmobile_banner');
					  $sec_bottom_cnt = get_sub_field('sec_bottom_cnt');
					  $sec_bottom_banner = get_sub_field('sec_bottom_banner');

	?> 
	<section class="block-section lesstime-wrapper pg-14">
		<div class="container">
			<div class="magic-content">
				<h2><?php echo $heading; ?></h2>
				<h4 class="font-normal"><?php echo $paragraph; ?></h4>
				<h3 class="font-normal"><?php echo $subheading; ?></h3>

				<div class="inner-image">
<picture>
						<source media="(max-width:767px)" srcset="/wp-content/uploads/2024/08/Mobile-image-2.png" >
						<img src="/wp-content/uploads/2024/08/MS-Diagram.png" alt="The Magic Formula: Intake & Routing" title="The Magic Formula: Intake & Routing"  width="1454" height="430" fetchpriority="auto" loading="lazy">
					</picture>
					
					
		             <div class="magic-sub-section">
                    <div class="row">
                         <div class="col-lg-6 col-md-12 col-sm-12">
                             <div class="card-magic">
                                <div class="col-lg-12 card-im">
                                    <div class="row mag-row">
                                        <div class="col-lg-8">
                                            <p class="para-magic" >Magic Submission ingests submitted documents in
                                                various formats and methods streamlining ingestion
                                                and improving efficiency by handling a wide variety of
                                                inputs.
                                                
                                                
                                                </p>
                                        </div>
                                        <div class="col-lg-4">
                                            <button class="in-but" >Ingest</button>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="col-lg-12  card-im magic-down">
                                    <div class="row mag-row">
                                        <div class="col-lg-8 ">
                                            <p class="para-magic" >AI models extract data from structured, semistructured, and unstructured documents, ensuring all
                                                relevant information is accurately captured.
                                                </p>
                                        </div>
                                        <div class="col-lg-4">
                                            <button class="in-but in-but-4" >Extract</button>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="col-lg-12  card-im magic-down">
                                    <div class="row mag-row">
                                        <div class="col-lg-8">
                                            <p class="para-magic" >At this step, each submission and its data elements
                                                are verified through confidence checks, with
                                                exception handling and Knock outs performed based
                                                on global clearance rules.
                                                </p>
                                        </div>
                                        <div class="col-lg-4">
                                            <button class="in-but" >Clear</button>
                                        </div>
                                    </div>
                                </div>
                                 <!--  -->
                                <div class="col-lg-12 card-im magic-down-1 new-mag-1">
                                    <div class="row mag-row">
                                        <div class="col-lg-8">
                                            <p class="para-magic" >Routed based on tenant-specific rules and criteria, such as use case, risk type, and underwriter authority. It is directed to the appropriate downstream systems, API, or underwriting workbenches 
                                                </p>
                                        </div>
                                        <div class="col-lg-4">
                                            <button class="in-but" >Route</button>
                                        </div>
                                    </div>
                                </div>
                             </div>
                         </div>

 <!-- sec section  -->

                         <div class="col-lg-6 col-md-12 col-sm-12">
                            <div class="card-magic">
                                <div class="col-lg-12 magic-zig">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <button class="in-but" >Classify</button>
                                        </div>
                                        <div class="col-lg-8">
                                            <p class="para-magic par-ma-1" >Documents are automatically classified and
                                                accurately sorted based on their content and
                                                predefined criteria or preferences, ensuring they are efficiently processed.  </p>
                                        </div>
                                    
                                    </div>
                                </div>
                                <!--  -->
                                <div class="col-lg-12 magic-zig new-magic ">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <button class="in-but in-but-2" >Normalize</button>
                                        </div>
                                        <div class="col-lg-8">
                                            <p class="para-magic par-ma-1" >Data is normalized to ensure consistency and meet
                                                tenant-specific requirements. This process
                                                standardizes data based on pre-defined
                                                nomenclature, providing tenants with contextual,
                                                relevant and uniform data.
                                                </p>
                                        </div>
                                      
                                    </div>
                                </div>
                                <!--  -->
                                <div class="col-lg-12 col-lg-12 magic-zig new-magic-1 ">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <button class="in-but in-but-3" >Enrich</button>
                                        </div>
                                        <div class="col-lg-8">
                                            <p class="para-magic par-ma-1" >Upon clearance, all fields are verified and validated, and any missing, incorrect, or inconsistent fields are enriched, including NAICS and ISO codes.
                                                </p>
                                        </div>
                                       
                                    </div>
                                </div>
                                 <!--  -->
                           
                             </div>
                        </div>
                    </div>
                </div>
					
					
				</div>

<style>
    .magic-sub-section {
width: 93%;
    margin: 5rem auto;
}
	.magic-img {
		transform:scale(1.25)
	}

    .para-magic {
    color: #000;
    text-align: end;
}
	button.in-but.in-but-2 {
    padding: 0.5rem 1.4rem 0.5rem 1.4rem;
}
button.in-but.in-but-3 {
    padding: 0.5rem 2.3rem 0.5rem 2.3rem;
}
button.in-but.in-but-4 {
    padding: 0.5rem 1.6rem 0.5rem 1.6rem;
}
button.in-but {
    background-color: #12341D;
    border: none;
    padding: 0.5rem 2rem 0.5rem 2rem;
    border-radius: 5rem;
    margin-left: -6rem;
	font-size: 1.35rem;
}
button.in-but:hover{
	background-color:#A8823F;
}
.lesstime-wrapper .container {
    width: 84% !important;
}
p.para-magic.par-ma-1 {
    text-align:left;
    margin-left: -6rem;
}
.col-lg-12.card-im::before {
    position: absolute;
    content: "";
    background-image: url(/wp-content/uploads/2024/08/magic-ar-1.png);
    background-size: contain;
    background-repeat: no-repeat;
    width: 100%;
    height: 11rem;
    display: block;
    /* right: 0; */
    left: 75%;
    top: 1rem;
}
.col-lg-12.magic-zig::before {
    /* content: ""; */
    position: absolute;
    content: "";
    background-image: url(/wp-content/uploads/2024/08/magic-arr.png);
    background-size: contain;
    background-repeat: no-repeat;
    width: 100%;
    height: 11rem;
    display: block;
    /* right: 0; */
    left: -9rem;
    top: 1.2rem;
}
.col-lg-12.card-im,
.col-lg-12.magic-zig{
    position: relative;
}
.col-lg-12.magic-zig.new-magic {
    margin-top: 11.4rem;
}
.col-lg-12.card-im.magic-down {
    margin-top: 9.5rem;
}

.col-lg-12.col-lg-12.magic-zig.new-magic-1 {
    margin-top: 7.5rem;
}
.col-lg-12.card-im.magic-down-1 {
    margin-top: 7.8rem;
}
.col-lg-12.magic-zig {
    margin-top: 8.5rem;
}
.col-lg-12.new-mag-1::before {
    display: none;
}



@media (max-width:992px) {

    .lesstime-wrapper .container {
        width: 100% !important;
        padding: 0rem !important;
    }
    .para-magic {
        margin-top: 0.85rem;
        text-align: left;
    }
    



.col-lg-12.card-im::before {
    display:none;
}
button.in-but {
    margin-left: 0rem;
}
.col-lg-12.card-im.magic-down {
    margin-top: 3rem;
}
.col-lg-12.magic-zig::before {
    display: none;
}
p.para-magic.par-ma-1 {
    text-align:left;
    margin-left: 0rem;
}
.col-lg-12.magic-zig.new-magic {
    margin-top: 3rem;
}
.col-lg-12.col-lg-12.magic-zig.new-magic-1 {
    margin-top: 3rem;
}
.col-lg-12.card-im.magic-down-1 {
    margin-top: 3rem;
}
.col-lg-12.magic-zig {
    margin-top: 3rem;
}


.mag-row {
    display: flex;
    flex-direction: column-reverse;
}
.magic-sub-section {
    width: 100%;
}

}
	@media (max-width: 767px) {
		.magic-img {
		transform:scale(0)
	}
    .para-magic {
    margin-top: 0.85rem;
        text-align: center;
    }
    p.para-magic.par-ma-1 {
    text-align:center;
}
		.inner-more-cnt {
    padding-top: 2.5rem;
	padding-bottom: 2.5rem;
}
		button.in-but {
			background-color: #12341D;
			border: none;
			width: 100%;
			border-radius: 2rem;
			font-size: 1.85rem;
		}
	}
</style>
				
				

				<div class="row competitive-edge" style="display: none !important;">
					<?php if( have_rows('inner_page_details') ): ?>
					<?php while( have_rows('inner_page_details') ): the_row();
					  // vars
					  $image = get_sub_field('icon_image');
					  $title = get_sub_field('title');
					  $paragraph = get_sub_field('paragraph');
					?> 
					<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 magic-art">
						<div class="Endless-details">
							<div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
								<div class="endless-image">
									<img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" title="<?php echo $image['title']; ?>">
								</div>
							</div>
							<div class="col-xs-12 col-sm-12 col-md-9 col-lg-9">
								<div class="endless-content">
									<h5><?php echo $title; ?></h5>
									<?php echo $paragraph; ?>
								</div>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
					<?php endif; ?>
				</div>

				<div class="bottom-cnt">
					<p><?php echo $sec_bottom_cnt; ?></p>
				</div>
				<div class="inner-image inner-image-2">
					<picture>
						<source media="(max-width:767px)" srcset="/<?php echo $sec_bottom_banner['url']; ?>">
						<img src="<?php echo $sec_bottom_banner['url']; ?>" alt="<?php echo $sec_bottom_banner['alt']; ?>" title="<?php echo $sec_bottom_banner['title']; ?>" class="img-responsive">
					</picture>
				</div>

			</div>
		</div>
	</section>
	<?php endwhile; ?>
	<?php endif; ?>
	<!-- magic formula section ends-->

	<!-- howworks-circle -->
	<?php if( have_rows('how_does_it_work') ): ?>
	<?php while( have_rows('how_does_it_work') ): the_row();
					  // vars
					  $heading = get_sub_field('heading');
					  $subparagraph = get_sub_field('sub_paragraph');
					  $centercircle = get_sub_field('center_circle');
	?>
	<section class="howworks-circle" style="display:none;">
		<div class="icon-right icon-right-img" id="logostep_4">
		</div>
		<div class="container work-section">
			<div class="row">
				<div class=" work-content">
					<h2><?php echo $heading; ?></h2>
					<?php echo $subparagraph; ?>
				</div>
				<div class="col-lg-12 circle-twoboxwrap">
					<div class="outer_circle">
						<div class="inner_circle inner-icon">
							<img class="img-responsive" src="<?php echo $centercircle['url']; ?>" alt="<?php echo $centercircle['alt'] ?>" title="<?php echo $centercircle['title'] ?>" />
						</div>
						<ul class="_the_circle_story_slider circle_list_item list-inline">
							<?php if( have_rows('circle_slider') ): ?>
							<?php while( have_rows('circle_slider') ): the_row();
					  // vars
					  $count = get_sub_field('count');				
							?>					
							<li class="__item circle_<?php echo $count; ?>"><?php echo $count; ?></li>

							<?php endwhile; ?>
							<?php endif; ?>
						</ul>					
					</div>

					<div class="outer_content">
						<ul class="circle_story_item list-inline _the_circle_story_content">
							<?php if( have_rows('circle_slider') ): ?>
							<?php while( have_rows('circle_slider') ): the_row();
					  // vars
					  $count = get_sub_field('count');	
					  $icon = get_sub_field('icon');
					  $hovericon = get_sub_field('hover_icon');
					  $title = get_sub_field('title');
					  $content = get_sub_field('content');
							?>				
							<li class="__item circle_story_<?php echo $count; ?>">
								<h3 class="count-mob"><?php echo $count; ?>.</h3>
								<img class="img-responsive non-hover" src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt'] ?>" title="<?php echo $icon['title'] ?>" />
								<img class="img-responsive on-hover" src="<?php echo $hovericon['url']; ?>" alt="<?php echo $hovericon['alt'] ?>" title="<?php echo $hovericon['title'] ?>" />	
								<h3><?php echo $title; ?></h3>
								<h3 class="count"><?php echo $count; ?></h3>
								<?php echo $content; ?>
							</li>						
							<?php endwhile; ?>
							<?php endif; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endwhile; ?>
	<?php endif; ?>
	<!-- howworks-circle ends -->

	<!-- howworks-circle -->
	<?php if( have_rows('how_does_it_work') ): ?>
	<?php while( have_rows('how_does_it_work') ): the_row();
					  // vars
					  $heading = get_sub_field('heading');
					  $subparagraph = get_sub_field('sub_paragraph');
					  $centercircle = get_sub_field('center_circle');
	?>
	<!--<section class="howworks-circle reedit-circle">
		<div class="icon-right icon-right-img" id="logostep_4">
		</div>
		<div class="container work-section">
			<div class="row">
				<div class=" work-content">
					<h2><?php echo $heading; ?></h2>
					<?php echo $subparagraph; ?>
				</div>
				<div class="col-lg-12 circle-twoboxwrap">
					<div class="outer_circle">
						<div class="inner_circle inner-icon">
							<img class="img-responsive" src="<?php echo $centercircle['url']; ?>" alt="<?php echo $centercircle['alt'] ?>" title="<?php echo $centercircle['title'] ?>" />
						</div>
						<ul class="_the_circle_story_slider circle_list_item list-inline">
							<?php if( have_rows('circle_slider') ): ?>
							<?php while( have_rows('circle_slider') ): the_row();
					  // vars
					  $count = get_sub_field('count');				
							?>					
							<li class="__item circle_<?php echo $count; ?>"><?php echo $count; ?></li>

							<?php endwhile; ?>
							<?php endif; ?>
						</ul>					
					</div>

					<div class="outer_content">
						<ul class="circle_story_item list-inline _the_circle_story_content">
							<?php if( have_rows('circle_slider') ): ?>
							<?php while( have_rows('circle_slider') ): the_row();
					  // vars
					  $count = get_sub_field('count');	
					  $icon = get_sub_field('icon');
					  $hovericon = get_sub_field('hover_icon');
					  $title = get_sub_field('title');
					  $content = get_sub_field('content');
							?>				
							<li class="__item circle_story_<?php echo $count; ?>">
								<h3 class="count-mob"><?php echo $count; ?>.</h3>
								<img class="img-responsive non-hover" src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt'] ?>" title="<?php echo $icon['title'] ?>" />
								<img class="img-responsive on-hover" src="<?php echo $hovericon['url']; ?>" alt="<?php echo $hovericon['alt'] ?>" title="<?php echo $hovericon['title'] ?>" />	
								<h3><?php echo $title; ?></h3>
								<h3 class="count"><?php echo $count; ?></h3>
								<?php echo $content; ?>
							</li>						
							<?php endwhile; ?>
							<?php endif; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>-->
	<?php endwhile; ?>
	<?php endif; ?>
	<!-- howworks-circle ends -->
	
	<!--analyze Loss Runs instantly section start-->
	<section class="commercial-lines-section loss-extract runs-instantly" id="ra-fd5">
		<div class="container">
			<div class="row start-stone-cnt flex">
				<div class="col-sm-8 col-md-8 col-lg-8">
					<div class="leading-commercial">
						<h2>Magic Submission can analyze Loss Runs instantly! Learn more with our in-depth brochure!
						</h2>
					</div>
				</div>
				<div class="col-sm-4 col-md-4 col-lg-4">
					<div class="learn-starstone text-center" id="ra-f5-req">
						<a class="banner-button" href="/wp-content/uploads/2024/09/Loss-runs.pdf" target="_blank">Download</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<style>		
		
		@media (max-width:991px){
			.runs-instantly .leading-commercial h2{
			width:100%!important;
		}
		}
	</style>
	<!--analyze Loss Runs instantly section start-->

	<!-- Accelerate your underwriting Start -->
	<?php if( have_rows('accelerate_your_underwriting') ): ?>
	<?php while( have_rows('accelerate_your_underwriting') ): the_row();
					  // vars
					  $heading = get_sub_field('heading');
					  $paragraph = get_sub_field('paragraph');
	?>
	
	<section class="accelerate-underwriting-sec">
		<div class="container">
			<div class="row competitive-edge">
				<h3><?php echo $heading; ?></h3>
				<p><?php echo $paragraph; ?></p>
				<div class="row business-benefits-cnt">
					<?php if( have_rows('list_of_magic_submission') ): ?>
					<?php while( have_rows('list_of_magic_submission') ): the_row();
					  // vars
					  $icon = get_sub_field('icon');
					  $paragraph = get_sub_field('paragraph');
					?>
					<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 inner-cnt">
						<div class="Endless-details">
							<div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
								<div class="endless-image">
								<img class="img-responsive ls-is-cached"
     src="<?php echo $icon['url']; ?>"
     alt="<?php echo $paragraph; ?>"
     title="<?php echo $paragraph; ?>"
     width="72"
     height="72"
     fetchpriority="auto"
     loading="lazy" />
								</div>
							</div>
							<div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
								<div class="endless-content">
									<p><?php echo $paragraph; ?></p>
								</div>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
					<?php endif; ?>
					<p>Advantages observed in the core underwriting process of commercial insurance companies</p>
				</div>
			</div>
		</div>
	</section>
	<?php endwhile; ?>
	<?php endif; ?>
	<!-- Accelerate your underwriting End -->



	<!-- underwiting section starts -->
	<section class="analyst-section accelerate-your-underwriting">
		<!--  Testimonial section start -->
		<section class="analyst-section">
			<div class="container">
				<div class="heading">
					<h2>Recent Analyst &amp; Industry Awards and Recognition</h2>
				</div>
				<div class="slide-arrow clearfix">
					<ul class="rel-slide-icon">
						<li><img alt="Prev" title="Prev"  class="img-responsive testi-left lazyload" src="/wp-content/uploads/2022/09/slide-left-black.png"><noscript><img src="/wp-content/uploads/2021/10/slide-left.png" alt="Prev" title="Prev" class="img-responsive testi-left"></noscript></li>
						<li><img alt="Next" title="Next"  class="img-responsive testi-right lazyload" src="/wp-content/uploads/2022/09/slide-right-black.png"><noscript><img src="/wp-content/uploads/2021/10/slide-right.png" alt="Next" title="Next" class="img-responsive testi-right"></noscript></li>
					</ul>
				</div>
				<div class="analyst-slider-parent">
					<!-- loop start -->
					
					<div class="analyst-slider">
						<div class="slider-item">
							<div class="image">
								<picture>
									<img src="/wp-content/uploads/2024/03/dataos-logo.png" alt="Datos Insights" title="Datos Insights" width="335" height="149" fetchpriority="auto" loading="lazy">
								</picture>
							</div>
							<div class="para">
								<p>IntellectAI's Magic Submission is recognized as an Intelligent Document Processing Ecosystem Solution Provider in Datos Insights'  "Underwriting Ecosystem Map for P/C Insurers" report.</p>
							</div>
						</div>
					</div>

					<div class="analyst-slider">
						<div class="slider-item">
							<div class="image">
								<picture>
									<img src="/wp-content/uploads/2024/03/dataos-logo.png" alt="Datos Insights" title="Datos Insights" width="335" height="149" fetchpriority="auto" loading="lazy">
								</picture>
							</div>
							<div class="para">
								<p>Magic Submission is recognized as an 'AI Insights & Language AI Solution Provider' in Datos Insights report 'AI Solution Providers for Insurance'.</p>
							</div>
						</div>
					</div>

					<div class="analyst-slider">
						<div class="slider-item">
							<div class="image">
								<picture>
									<source media="(max-width:767px)" srcset="/wp-content/uploads/2022/05/ai-celent-model-insurer.png">
									<img src="/wp-content/uploads/2022/05/ai-celent-model-insurer.png" alt="Celent Model Insurer" title="Celent Model Insurer"  width="683" height="543" fetchpriority="auto" loading="lazy"/>
								</picture>
							</div>
							<div class="para">
								<p>Amerisure wins Celent Model Insurer Award 2022 in the Legacy and Ecosystem Transformation category for their underwriting transformation project using Intellect Xponent</p>
							</div>
						</div>
					</div>
					<div class="analyst-slider">
						<div class="slider-item item-1">
							<div class="image">
								<picture>
									<source media="(max-width:767px)" srcset="/wp-content/uploads/2022/07/magic-submission-quadrant-1.png">
									<img src="/wp-content/uploads/2022/07/magic-submission-quadrant-1.png" alt="Novarica" title="Novarica" />
								</picture>
							</div>
							<div class="para">
								<p>&#8220;IntellectAI&#8217;s Magic Submission is positioned as an Intelligent Text Ingestion (ITI) Solution for Advanced Underwriting&#8221;, by Novarica</p>
								<p>-Intelligent Text Ingestion: Overview and Prominent Providers</p>
							</div>
						</div>
					</div>


					<!-- slide 2 -->
					<div class="analyst-slider">
						<div class="slider-item">
							<div class="image">
								<picture>
									<source media="(max-width:767px)" srcset="/wp-content/uploads/2022/05/ai-celent-wealth-manager.png">
									<img src="/wp-content/uploads/2022/05/ai-celent-wealth-manager.png" alt="Model Wealth Manager Award" title="Model Wealth Manager Award"  width="383" height="275" fetchpriority="auto" loading="lazy" />
								</picture>
							</div>
							<div class="para">
								<p>IntellectAI powered St. James's Place Wealth Management wins Celent’s ‘Model Wealth Manager’ award in the ‘Emerging Technologies’ category for ‘New Business Innovative’ initiative. 2020</p>
							</div>
						</div>
					</div>

					<!-- slide 3 -->
					<div class="analyst-slider">
						<div class="slider-item">
							<div class="image">
								<picture>
									<source media="(max-width:767px)" srcset="/wp-content/uploads/2022/01/starstone-mob.png">
									<img alt="Starstone" title="Starstone" data-src="/wp-content/uploads/2022/01/starstone-1.png" class="lazyload" src="/wp-content/uploads/2022/01/starstone-1.png"  width="383" height="275" fetchpriority="auto" loading="lazy"/><noscript><img src="/wp-content/uploads/2022/01/starstone-1.png" alt="Starstone" title="Starstone"  width="383" height="275" fetchpriority="auto" loading="lazy"/></noscript>
								</picture>
							</div>
							<div class="para">
								<p>How StarStone Specialty Insurance leveraged unstructured data to improve underwriting and went on to win Celent’s 2017 Model Insurer Award.</p>
							</div>
						</div>
					</div>
					<!-- slide 4 -->
					<div class="analyst-slider">
						<div class="slider-item">
							<div class="image">
								<picture>
									<source media="(max-width:767px)" srcset="/wp-content/uploads/2022/01/aite-mob.png">
									<img alt="Aite" title="Aite"  src="/wp-content/uploads/2022/01/aite.png"  width="383" height="275" fetchpriority="auto" loading="lazy"/><noscript><img src="/wp-content/uploads/2022/01/aite.png" alt="Aite" title="Aite" /></noscript>
								</picture>
							</div>
							<div class="para">
								<p>IntellectAI recognized as a “Full AI Suite Provider” who can help carriers streamline their underwriting workflows</p>
							</div>
						</div>
					</div>
					<!-- slide 5 -->
					<div class="analyst-slider">
						<div class="slider-item">
							<div class="image">
								<picture>
									<source media="(max-width:767px)" srcset="/wp-content/uploads/2022/01/novarica-1-mob.png">
									<img alt="Novarica" title="Novarica" src="/wp-content/uploads/2022/01/novarica-1.png"  width="383" height="275" fetchpriority="auto" loading="lazy" /><noscript><img src="/wp-content/uploads/2022/01/novarica-1.png" alt="Novarica" title="Novarica" /></noscript>
								</picture>
							</div>
							<div class="para">
								<p>Intellect Risk Analyst implementation at Liberty Mutual featured as a case study in the Data and Analytics category by Novarica in their 9th Annual case study compendium report, “Insurance Technology Case Study
									Compendium 2020”</p>
							</div>
						</div>
					</div>

					<!-- loop ends -->
				</div>
			</div>
		</section>
		<!-- Testimonial section ends -->
		<!-- want-to-learn more section starts -->
		<section class="want-to-learmore">
			<?php if( have_rows('want_to_learn_more') ): ?>
			<?php while( have_rows('want_to_learn_more') ): the_row();
					  // vars

					  $heading = get_sub_field('heading');
					  $paragraph = get_sub_field('paragraph');
			?>

			<div class="container">
				<div class="inner-more-cnt">
					<h3><?php echo $heading; ?></h3>
					<div class="para-main">
						<p><?php echo $paragraph; ?></p>
					</div>
					<div class="learn-session-count">
						<div class="row">
							<?php if( have_rows('more_details') ): ?>
							<?php while( have_rows('more_details') ): the_row();
					  // vars
					  $iconimage = get_sub_field('icon_image');
					  $title = get_sub_field('title');
					  $paragraph = get_sub_field('paragraph');
					  $button_name = get_sub_field('button_name');
					  $button_link = get_sub_field('button_link');
							?>

							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
								<div class="card-learn-more">
									<div class="col-lg-5 col-md-5 col-sm-5 col-xs-4 column-image">
										<div class="image">
											<img class="img-responsive" src="<?php echo $iconimage['url']; ?>" alt="<?php echo $title; ?>" title="<?php echo $title; ?>"  width="71" height="96" fetchpriority="auto" loading="lazy"/>
										</div>
									</div>
									<div class="col-lg-7 col-md-7 col-sm-7 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4><?php echo $title; ?></h4>
											</div>
											<div class="para">
												<p><a target="_blank" href="<?php echo $button_link; ?>"><?php echo $paragraph; ?></a>
												</p>
											</div>
											<div class="button-div">
												<a target="_blank" href="<?php echo $button_link; ?>" class="button"><?php echo $button_name; ?></a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<?php endwhile; ?>
							<?php endif; ?>  
						</div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
			<?php endif; ?>  
		</section>
		<!-- want-to-learn more section ends -->
		<!-- ready section starts -->
		<section class="faq-section">
				<div class="container">					

					<style>
						.faq-answer p {
							text-align: left !important;
						}
						.faq-section {  
							margin: 0 auto;
							padding: 2rem;
							font-family: Arial, sans-serif;
						}

						.faq-title {
							font-size: 2rem;
							text-align: center;
							margin-bottom: 2rem;
							color: #A7813E !important;
						}

						.faq-item {
							border-radius: 0.6rem;
							margin-bottom: 1rem;
							background: #fdfdfd;
							border: 0.1rem solid #eee;
							overflow: hidden;
						}

						.faq-question {
							width: 100%;
							text-align: left;
							padding: 2rem 1.6rem;
							font-size: 1.6rem;
							font-weight: 600;
							background: rgb(220 169 114 / 45%);
							border: none;
							cursor: pointer;
							display: flex;
							justify-content: space-between;
							align-items: center;
							color: #000;
						}
						.faq-answer p {
							width: 95%;
						}
						.faq-icon {
							transition: transform 0.3s ease;
							background: #21552f;
							font-size: 2rem;
							color: #fff;
							padding: 0.2rem 1rem;
							border-radius: 100%;
							width:3rem;
							height:3rem;
							line-height:1.35;
							font-weight:300;
						}
						button.faq-btn a {
							color: #fff;
							font-weight:500;
						}
						button.faq-btn:hover a {
							color: #fff;
						}

						.faq-answer {
							max-height: 0;
							overflow: hidden;
							padding: 0 2rem;
							background: rgb(220 169 114 / 45%);
							font-size: 1.3rem;
							line-height: 1.8rem;
							transition: max-height 0.4s ease, padding 0.3s ease;
						}

						.faq-item.active .faq-answer {
							max-height: 20rem; /* big enough to fit content */
							padding: 1.2rem 2rem;
							background: rgb(220 169 114 / 75%);
						}
						/* 
						.faq-item.active .faq-icon {
						transform: rotate(45deg);
						background: #a87b00;
						font-size: 1.6rem;
						padding: 0rem 0.65rem;
						border-radius: 50%;
						color: #fff;
						} */
						.faq-item.active .faq-icon {
							animation: spinAndStop 0.5s ease-in-out forwards;
							background: #A7813E;
							font-size: 2rem;
							padding: 0.2rem 1rem;
							border-radius: 50%;
							color: #fff;
						}

						@keyframes spinAndStop {
							0% {
								transform: rotate(0deg);
							}
							100% {
								/* 3 full spins (1080°) + final 45° stop */
								transform: rotate(225deg);
							}
						}

						.faq-btn {
							display: inline-block;
							margin: 1.35rem 0;
							padding: 0.8rem 1.6rem;
							font-size: 1.2rem;
							background: #12341d;
							color: #fff;
							border: none;
							border-radius: 0.4rem;
							cursor: pointer;
						}
						.faq-btn:hover {
							background:#1e4d2d !important;
						}
						.active button.faq-question {
							background: rgb(220 169 114 / 75%);
						}

						@media (max-width:767px){
							.faq-item.active .faq-answer {
								max-height: 30rem;
							}
							.faq-question, .faq-item .faq-answer {
								padding-left:2rem !important;
								padding-right:2rem !important;
								text-align:left !important;
							}
							.faq-answer p {
								text-align: left;
							}
							.faq-section {
								padding: 2rem 0;
							}
						}
					</style>


					<h2 class="faq-title">Frequently Asked Questions</h2>



					<div class="faq-item">
						<button class="faq-question">
							What is Magic Submission? 
							<span class="faq-icon">+</span>
						</button>
						<div class="faq-answer">
							<p>Magic Submission is an AI-based submission ingestion, extraction, enrichment, triage, and routing system designed for commercial and specialty insurance. It automates handling submissions, ensuring efficient document classification and data extraction through AI and 3rd party integrations.</p>
							<button class="faq-btn"><a href="https://www.intellectai.com/magic-submission-overview/" target="_blank">Learn about Magic Submission </a></button>
						</div>
					</div>

					<div class="faq-item">
						<button class="faq-question">
							What are the key features of Magic Submission?
							<span class="faq-icon">+</span>
						</button>
						<div class="faq-answer">
							<p>Magic Submission offers robust capabilities such as data extraction, classification and extraction, data normalization and enrichment, loss run processing, business rule validation, clearance checks, configurable business rules, among others.
							</p>
						</div>
					</div>

					<div class="faq-item">
						<button class="faq-question">
							What file formats does Magic Submission support?
							<span class="faq-icon">+</span>
						</button>
						<div class="faq-answer">
							<p>
								Magic Submission supports various document types, including Word documents, PDFs, Excel spreadsheets, and MSG/HTML/EML emails.
							</p>
							
						</div>
					</div>
					
					<div class="faq-item">
						<button class="faq-question">
							From what type of documents can you ingest and extract data?
							<span class="faq-icon">+</span>
						</button>
						<div class="faq-answer">
							<p>
								Magic Submission can ingest and extract from both structured and unstructured documents, such as ACORDs, SOVs, driver and vehicle lists, emails, broker specifications, supplemental applications, and loss runs.
							</p>
							
						</div>
					</div>
					
					<div class="faq-item">
						<button class="faq-question">
							Can Magic Submission support a scanned document that is partially digital and partially handwritten?
							<span class="faq-icon">+</span>
						</button>
						<div class="faq-answer">
							<p>
								Yes, we can support a scanned document that is partially digital and partially handwritten.
							</p>
							
						</div>
					</div>
					
					<div class="faq-item">
						<button class="faq-question">
							Do you offer human-in-the-loop?
							<span class="faq-icon">+</span>
						</button>
						<div class="faq-answer">
							<p>Yes, Magic Submission uses a robust UI for human-in-the-loop (HIL) validation. The IntellectAI operations team validates low-confidence data before returning it to the client, ensuring high data accuracy and seamless operations for underwriters.
							</p>
							<button class="faq-btn"><a href="https://www.intellectai.com/contact-us/" target="_blank">Schedule a Consultation </a></button>
							
						</div>
					</div>
					
					<div class="faq-item">
						<button class="faq-question">
							How is the extracted output shared?
							<span class="faq-icon">+</span>
						</button>
						<div class="faq-answer">
							<p>Magic Submission extracts the data from different sources and normalizes the data, which will be shared as the final JSON output.
							</p>
							
						</div>
					</div>

				</div>
			</section>

			<script>
				document.querySelectorAll(".faq-question").forEach(button => {
					button.addEventListener("click", () => {
						const faqItem = button.parentElement;
						const allItems = document.querySelectorAll(".faq-item");

						// Close all other items
						allItems.forEach(item => {
							if (item !== faqItem) {
								item.classList.remove("active");
							}
						});

						// Toggle current one
						faqItem.classList.toggle("active");
					});
				});
			</script>
		
		<section class="ready-section">
			<div class="container">
				<div class="row">
					<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
						<div class="heading">
							<h2>Ready when you are!
							</h2>
						</div>
						<div class="para">
							<p>Connect with a product expert to see how the product automates workflow for underwriters.
							</p>
						</div>
						<div class="banner-btn find-btn">
							<a class="banner-button find-btn" href="javascript: void(0)" id="talk-to-us-magic">
								Talk to us 
							</a>
						</div>
					</div>
					<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
						<div class="image">
							<img src="/wp-content/uploads/2024/08/Asset-2-copy.png" alt="Talk to Us" title="Talk to Us"  width="311" height="229" fetchpriority="auto" loading="lazy"/>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- ready section ends -->
		</div>

	<!-- #request demo form-->
	<div id="custom-req-modal-magic-form" class="custom-modal-section">
		<div class="custom-modal-content">
			<div class="close-layer">

			</div>
			<span class="custom-close1">×</span>
			<h2>Magic Submission</h2>
			<!--[if lte IE 8]>
<script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/v2-legacy.js"></script>
<![endif]-->
			<script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/v2.js"></script>
			<script>
				hbspt.forms.create({
					region: "na1",
					portalId: "2147304",
					formId: "0914753a-64c6-4afa-b49e-3c0f8e36ed2c"
				});
			</script>
		</div>
	</div>


	<?php //get_footer(); ?>
	
	<?php include('na-footer.php'); ?>

	<!-- magic-submission bg style -->
	<style>
		.section.transform-your-business.transforms-section.ready-section {
			background-color: #f5f5f5 !important;
			padding-top: 3.3rem !important;
			padding-bottom: 3.3rem !important;
		}
		.na-entire-magic-pg section.transform-your-business {
			background-color: #fff !important;
			padding-top: 3.3rem !important;
			padding-bottom: 3.3rem !important;
		}
		.na-entire-magic-pg section.we-love-section {
  background-color:#12341D;
  margin: 5.5rem 0 0rem;
  padding: 3rem 0 !important;

}
		.na-entire-magic-pg section.howworks-circle {
			padding-bottom: 1.5rem !important;
		}
		.analyst-section .slider-item {
			border: 0.1rem solid #f1f1f1;
		}
		.na-entire-magic-pg section.accelerate-your-underwriting .analyst-section {
			padding-bottom: 0 !important;
		}
		.na-entire-magic-pg section.accelerate-your-underwriting {
			padding-top: 0 !important;
			padding-bottom: 0 !important;
		}
		.work-content {
			padding-top: 0 !important;
		}
		.work-content h2 {
			margin-top: 0;
		}
		.lesstime-wrapper .inner-image img {
			margin-top: 2rem;
		}
		.na-entire-magic-pg section.accelerate-your-underwriting section:nth-child(odd) {
			background-color: #fff !important;
		}
		.na-entire-magic-pg section.accelerate-your-underwriting section:nth-child(even) {
			background-color: #f5f5f5 !important;
		}

		section.transform-your-business h2,
		section.accelerate-underwriting-sec h3,
		.analyst-section .heading h2,
		.ready-section .heading {
			margin-top: 0;
		}
		.circle_story_item._the_circle_story_content li.circle_story_4 {
			bottom: 9.6rem;
		}
	
		section.lesstime-wrapper .inner-image img {
			margin: 2.5rem auto 0;
			width: 100%;
		}
		/*-- marquee form --*/
		.header-marquee label.hs-form-booleancheckbox-display {
			font-size: 1.25rem;
		}
		.header-marquee ul.inputs-list{
			padding-left: 0;
		}
		.header-marquee .input ul.inputs-list li.hs-form-booleancheckbox{
			text-align: left;
		}
		.header-marquee .hbspt-form .hs-form>div .input input, textarea {
			font-size: 1.25rem !important;
			border: 0;
			border-bottom: .15rem solid #cad5e2;
			background: transparent;
		}
		.header-marquee input.hs-button.primary.large {
			background-image: none;
			padding: 1rem 1.5rem;
			font-size: 1.25rem !important;
			background: #4924AB !important;
			border-color: #4924AB !important;
			font-weight: 600;
			width: 35%;
			margin-top: 1rem;
		}
		.header-marquee input.hs-button.primary.large:hover, input.hs-button.primary.large:focus {
			background-image: none;
			border: 0 !important;
			background: #f82774 !important;
			border-color: #f82774 !important;
			color: #fff !important;
		}
		.header-marquee .input ul.inputs-list li.hs-form-booleancheckbox input#t_c-ba70523a-52f7-49bb-87cd-18bb067dfdf8 {
			width: 9% !important;
			height: 1.05rem;
			margin-bottom: 0;
			margin-top: 1rem;
		}
		.header-marquee .hs-richtext.hs-main-font-element p {
			font-size: 2.3rem !important;
			color: #f82774 !important;
			line-height: 1.25;
			margin-bottom: 0;
		}
		.header-marquee .hs-richtext.hs-main-font-element p strong{
			font-weight: 400 !important;
		}
		.header-marquee label.hs-error-msg.hs-main-font-element, label.hs-main-font-element {
			font-weight: 400;
			color: #f2545b;
			font-size: 1.25rem;
			margin-bottom: 0;
		}
		.header-marquee label.hs-form-booleancheckbox-display span, label.hs-form-booleancheckbox-display span a {
			font-weight: 400;
			font-size: 1.05rem;
		}
		.header-marquee .custom-modal-content .hbspt-form {
			padding-left: 7%;
			padding-right: 7%;
		}
		.header-marquee ul.no-list.hs-error-msgs.inputs-list {
			margin-bottom: 0;
		}
		.header-marquee .hs-fieldtype-text.field.hs-form-field {
			min-height: 100%;
			max-height: 100%;
		}
	.we-love-section .heading h1 {
    color: #fff !important;
   
}
		@media (max-width: 991px) {
			.na-entire-magic-pg section.we-love-section {
				padding-top: 3rem !important;
			}
			.circle-twoboxwrap {
				margin-top: 3rem;
			}
			.col-sm-4.col-md-4.col-xs-6.progress-percent {
				width: 33%;
			}
			.lesstime-wrapper .competitive-edge .magic-art:last-child .endless-content p {
				min-height: auto;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art:last-child {
				min-height: auto !important;
				height: auto !important;
			}
			.analyst-section {
				margin-top: 0;
			}
			.magic-content {
				margin-top: 0 !important;
			}
			.we-love-section .left-content {
				margin-top: 0rem;
			}
			.sub-desc p {
				width: 100% !important;
			}
			section.lesstime-wrapper .inner-image img {
				width: 100%;
			}
		} /* max-991 end tag */
		@media (min-width: 768px) {
			footer .footer-shape {
				background-color: #fff !important;
			}
			.work-content p {
				width: 100% !important;
			}
			section.accelerate-underwriting-sec {
				margin-top: 0 !important;
			}
		}
		@media (max-width: 767px) {
			.na-entire-magic-pg section:nth-child(odd),
			.section.transform-your-business.transforms-section.ready-section {
				padding-top: 2.5rem !important;
				padding-bottom: 2.5rem !important;
			}
			.na-entire-magic-pg section:nth-child(even),
			.na-entire-magic-pg section.transform-your-business {
			
			}
			.na-entire-magic-pg section.we-love-section {
				padding-top: 2rem !important;
				margin-top: 7rem !important;
				
			}
			.na-entire-magic-pg section.accelerate-your-underwriting {
				padding-top: 0 !important;
				padding-bottom: 0 !important;
			}
			.na-entire-magic-pg section.ready-section {
				padding-bottom: 2.5rem !important;
			}
			.ready-section .image {
				margin-top: 3rem;
			}
			.we-love-section .image {
				margin-top: 3rem;
			}
			.lesstime-wrapper .inner-image img {
				margin-top: 2rem;
			}
			.analyst-section .image img {
				width: 100%;
				max-width: 16rem;
			}
			.row.business-benefits-cnt {
				margin-top: 1rem;
			}
			.we-love-section .image img {
				margin: 0 !important;
				max-width: 400px;
			}
			section.lesstime-wrapper .inner-image img {
				max-width: 320px;
				height:25rem !important;
			}
			section.value-driven-sec img {
				max-width: 340px;
			}
			.lesstime-wrapper .competitive-edge img {
				height: 7rem !important;
				width: 9rem !important;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				margin-bottom: 2rem !important;
			}
		}
	</style>
	<!-- magic-submission bg style end -->
	<!-- magic submission global ends -->
	<?php } ?>

	<!-- magic invoice apac starts-->
	<?php
	global $post;
	if( $post->ID == 11245) { ?>
	<?php include "apacheader.php" ?>

	<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic.css?load=68" rel="stylesheet">
	<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic-sub.css?ls=8" rel="stylesheet">
	<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic-sub-2.css?qs=3" rel="stylesheet">
	<style>
		.we-love-section .heading h1, section.transform-your-business h2, .transforms-section .heading h2, .block-section .magic-content h2, .work-content h2, section.accelerate-underwriting-sec h3, .analyst-section .heading h2, section.want-to-learmore .inner-more-cnt h3, .ready-section .heading h2 {
			
			font-weight: 400 !important;
		}
		.ready-section .para p{
			text-align: left;
		}
		section.value-driven-sec .row.value-cnt {
			margin-bottom: 0rem;
		}
		section.want-to-learmore .inner-more-cnt p{
			text-align: left;
		}
		.lesstime-wrapper .row.competitive-edge .magic-art{
			height: 28rem;
		}
		.transforms-section h3.pro-tit{
			font-size: 1.15rem;
			color: #000 !important;
		}
		.Endless-details .endless-image img{
			height:5rem !important;
		}
		.col-sm-4.col-md-2.col-xs-6.progress-percent {
			width: 19.5%;

		}
		.we-love-section .banner-btn .banner-button:hover{

			color: #2c1b53 !important;
		}
		.howworks-circle .container.work-section{
			width: 100% !important;
		}

		.we-love-section .para p{
			color: #fff !important;
			margin-bottom: 2rem;
		}
		.circle_story_item li h3 {
			padding: 0 1.5rem;
		}
		.circle_story_item._the_circle_story_content li.circle_story_4 h3 {
			padding-right: 3rem;
		}
		.analyst-section .heading h2:nth-child(1) {
			display: block;
		}
		section.analyst-section.accelerate-your-underwriting {
			padding: 0;
		}
		.ready-section .heading h2 {
			margin: 0;
		}
		.analyst-section .heading h2 {
			font-weight: 500;
		}
		.outer_circle ul li{
			z-index: 99;
		}
		.heading {
			text-align: center;
		}
		.progress {
			margin-bottom: 0;
		}
		section.value-driven-sec img {
			width: 80%;
		}
		/* 	.lesstime-wrapper .inner-image-2 img {
		margin: -7.5rem auto 0;
		} */
		/* 	.bottom-cnt {
		position: relative;
		top: -15rem;
		} */
		.row.competitive-edge p {
			width: 80%;
			margin: 0 auto;
		}
		.transforms-section .progress {
			width: 14rem;
		}
		.col-sm-4.col-md-4.col-xs-6.progress-percent {
			width: 16%;
		}
		.we-love-section .left-content {
			margin-top: 0;
		}
		.we-love-section .image img {
			height: auto;
		}
		.inner_circle.inner-icon img {
			top: 6rem;
			left: 6.5rem;
			width: 60%;
		}
		.we-love-section {
			margin-top:6.2rem !important;
		}
		@media(max-width: 991px){
			.col-sm-4.col-md-2.col-xs-6.progress-percent {
				width: 33.3%;
			}
		}
		@media(max-width: 767px){
			.bottom-cnt {
				position: relative;
				top: 0;
			}
			.lesstime-wrapper .inner-image img {
				margin: 3.5rem auto 0;
			}
			.na-entire-magic-pg section.we-love-section{
				padding-left:0 !important;
			}
		}
	</style>

	<style>
		section.want-to-learmore .card-learn-more {
			margin-top: 0;
		}
		section.want-to-learmore .inner-more-cnt .para-main p{
			margin-bottom: 2rem;
		}
		.block-section .magic-content h4.font-normal{
			margin-top: 2.25rem;
			margin-bottom: 2.5rem;
		}
		.transform-your-business h2.text-center {
			margin: 1rem 0;
		}
		.ready-section .button {
			margin-top: 3rem;
		}
		.we-love-section .heading h1{
			font-weight: 400;
		}
		.we-love-section .para p{
			width: 78%;
		}
		.ready-section .para p{
			color:#000;
		}
		section.want-to-learmore .inner-more-cnt img{
			float: none;
			object-fit: contain;
		}
		section.accelerate-underwriting-sec {
			padding-bottom: 4rem !important;
		}
		section.accelerate-underwriting-sec .endless-content p{
			text-align: center;
			width: 90%;
			margin: 0 auto;
		}
		.Endless-details{
			display: block;

		}
		section.accelerate-underwriting-sec .endless-image img{
			margin: 0 auto;
		}
		section.accelerate-underwriting-sec h3{
			font-size: 2rem;
			color: #AE7F2E !important;
			margin-bottom: 1rem;
		}
		.row.business-benefits-cnt {
			margin-top: 1rem;
		}
		.accelerate-underwriting-sec {
			margin-top: 1rem !important;
			text-align: center;
		}
		.lesstime-wrapper .row.competitive-edge {
			margin-top: 2rem;
		}
		.lesstime-wrapper .row.competitive-edge .magic-art {
			height: 17.5rem;
		}

		section.block-section.lesstime-wrapper h4{
			line-height: 1.8;
		}
		section.block-section.lesstime-wrapper{
			padding: 1.5rem 0rem 0;
		}
		section.value-driven-sec.transforms-section{
			padding: 0;
		}
		.value-driven-sec .heading h3{
			text-align: center;
			margin-bottom: 2.5rem;
		}
		.value-driven-sec .heading h2{
			margin-bottom: 2rem;
		}
		.we-love-section .left-content {
			margin-top: 1rem;
		}
		.transforms-section p.invoice-process{
			margin: 2.5rem auto 3rem !important;
		}
		section.transform-your-business.transforms-section.ready-section {
			text-align: center;
			margin: 0;
		}
		section.transform-your-business.transforms-section {
			margin: 2rem 0 1rem;
		}
		.transform-your-business .magic-art {
			margin: 0rem 0 0.5rem;
			min-height: 12rem;
		}
		iframe.video {
			border: 0;
			width: 100%;
			padding: 0;
			margin: 0;
			height: 25rem;
		}
		.modal-dialog {
			width: 50%;
			margin: 10rem auto;
		}	
		.modal-open header {
			z-index: -1;
		}
		#req-demo .modal-dialog {
			width: 70%;
		}
		.curated-pop-up .modal-content {
			border-radius: 0;
			box-sizing: content-box;
			box-shadow: none;
			background: #337ab7;
		}
		.curated-pop-up button.close {
			position: absolute;
			right: -1.4rem;
			top: -1rem;
			background: #337ab7;
			width: 2.5rem;
			height: 2.5rem;
			z-index: 1000;
			opacity: 1;
			text-shadow: unset;
			color: #fff;
			border-radius: 100%;
		}
		button.close span {
			font-size: 2.2rem;
			line-height: 1.2;
			font-weight: normal;
			position: relative;
			top: -0.45rem;
		}
		.curated-pop-up .modal-body {
			padding: .5rem;
			background: #fff;
			border: .2rem solid #337ab7;
			margin: 0;
		}
		.modal-content {
			margin: auto;
			display: block;
			width: 85%;
			max-width: 70rem;
		}
		section.want-to-learmore .inner-more-cnt h4{
			font-weight: 400;
		}
		.we-love-section {
			margin: 11.5rem 0 0;
		}
		.transform-your-business.transforms-section p.sub-cnt {
			margin: 1.5rem auto 2rem;
		}
		.value-driven-sec.transforms-section .heading p {
			text-align: center;
			color: #2c1b55;
			margin: 3.5rem auto;
		}
		.lesstime-wrapper .competitive-edge .endless-content p {
			padding: 2rem 0 0;
		}
		.row.competitive-edge h2 {
			margin-bottom: 2.5rem;
		}
		.inner-cnt {
			min-height: 16rem;
		}
		section.accelerate-underwriting-sec {
			margin-top: 1rem 0 4rem;
			padding: 1rem 0 4rem !important;
		}
		@media(max-width: 991px){
			section.transform-your-business h2{
				margin-bottom: 2rem;
			}
			.Endless-details{
				margin-top: 1rem;
			}
			.magic-content {
				margin-top: 2rem !important;
			}
			.transform-your-business .magic-art {
				margin: 0;
				min-height: 16rem;
			}
			/* 		.value-driven-sec {
			padding: 0rem 1.5rem 0 !important;
		} */
			section.transform-your-business{
				padding: 0;
			}
			.transform-your-business h2.text-center {
				margin: 1rem 0 1rem;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				height: 17rem;
			}
			.accelerate-underwriting-sec h2{
				font-weight: 400 !important;
			}
			.modal-content{
				width: 100%;
			}
			iframe.video{
				height: 21rem;
			}

			.under {
				min-height: 11rem;
			}
			section.accelerate-underwriting-sec {
				padding: 9rem 0 0 !important;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				height: 20rem !important;
			}
		}
		@media (max-width: 767px){
			section.want-to-learmore .learn-session-count .image img{
				width: 60%;
				float: right;
			}
			section.want-to-learmore .learn-session-count .image{
				margin-top: 1rem;
			}
			section.want-to-learmore .card-learn-more {
				margin-top: 1rem !important;
			}
			section.want-to-learmore .inner-more-cnt .learn-session-count p {
				margin-bottom: 2rem !important;
			}
			.we-love-section .heading h1 {
				font-size: 2.2rem;
			}
			.modal-dialog {
				width: 90%;
				margin: 10rem auto;
			}
			iframe.video {
				height: 18rem;
			}
			.we-love-section {
				padding: 0 !important;
			}
			.we-love-section .para p{
				width: 100%;
			}
			.we-love-section .image {
				margin-top: 3rem;
			}
			.transforms-section p.sub-cnt{
				width: 100%;
			}
			section.transform-your-business.transforms-section.ready-section{
				padding: 0 !important;
			}
			section.transform-your-business.transforms-section {
				margin: 1rem 0 0rem;
			}
			.transform-your-business .endless-image img{
				margin: 0 auto;
			}
			.Endless-details {
				margin-top: 0;
			}
			.value-driven-sec .heading h2{
				font-size: 2.2rem !important;
			}
			section.value-driven-sec h3{
				font-size: 1.75rem;
			}
			.value-driven-sec .pull-right {
				margin-bottom: 2rem;
			}
			section.value-driven-sec .row.value-cnt {
				margin-bottom: 0rem;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				height: auto;
			}
			section.accelerate-underwriting-sec {
				margin-top: 0rem !important;
				padding: 0;
			}
			.lesstime-wrapper .competitive-edge .endless-content h5{
				font-size: 1.75rem;
			}
			section.accelerate-underwriting-sec h3 {
				font-size: 1.75rem;
			}
			section.accelerate-underwriting-sec {
				padding-bottom: 1.5rem !important;
			}
			section.value-driven-sec .row.value-cnt p {
				color: #000;
				font-weight: 400;
				margin-top: 0;
			}
			.value-driven-sec .heading h3{
				margin-bottom: 1.5rem;
			}
			section.want-to-learmore .inner-more-cnt h3 {
				font-size: 2.2rem;
				margin: 1rem 0 0;
			}
			section.want-to-learmore .inner-more-cnt h4{
				font-size: 1.75rem;
			}
			.block-section .magic-content h2:nth-child(1){
				font-weight: 400 !important;
			}
			section.want-to-learmore {
				padding: 1rem 0 0 !important;
			}
			.ready-section {
				padding: 0 0 2rem;
			}
			.ready-section .para {
				margin-top: 1rem;
			}
			/* 				.ready-section .image img {
			width: auto;
		} */
			.ready-section .heading {
				margin-top: 0;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				height: 100% !important;
				margin-bottom: 1.5rem;
			}
			section.accelerate-underwriting-sec {
				padding: 3rem 0 0 !important;
			}
		}

	</style>
	<div class="na-entire-magic-pg">
		<!-- we love section starts -->
		<!--Banner section start-->
		<section class="we-love-section">
			<div class="container">
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
						<div class="left-content">
							<div class="heading">
								<h1>Introducing the World's First NO TOUCH Invoice Processing with CDR Graph Technology<sup>TM</sup>
								</h1>
							</div>
							<div class="para">
								<p>It makes document processing so unbelievably easy, we had to call it Magic Invoice. </p>
							</div>
							<div class="banner-btn">
								<a class="banner-button" href="javascript:void(0)" id="request-demo-magic">TALK To US</a>
							</div>
						</div>
					</div>
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
						<div class="image">
							<picture>
								<source media="(max-width:767px)" srcset="/wp-content/uploads/2024/08/Magic-invoice.png">			 
								<img src="/wp-content/uploads/2024/08/Magic-invoice.png" alt="Magic invoice" title="Magic invoice">
							</picture>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- we love section ends -->

		<!-- Transform your business satrt -->
		<section class="transform-your-business transforms-section" style="margin-top: 0;">
			<div class="container">
				<div class="row">
					<h2 class="text-center">Invoice Processing Challenges</h2>
					<p class="sub-cnt text-center invoice-process">In today’s increasingly complex world with multitude of industries and processes within them, there are several challenges that arise while processing an invoice.</p>
					<div class="inner-cnt">
						<!--1st Box -->
						<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Complexity" title="Complexity" class="img-responsive" src="/wp-content/uploads/2024/08/Complexity.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Complexity:</h5>
										<p>Industry specific invoicing: Invoice can be multi-line or multi-page depending on industries 
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Variations and Quality" title="Variations and Quality" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-2-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Variations and Quality:</h5>
										<p>Vendor variations of invoices and low quality makes it difficult to process
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Buyer goes through" title="Buyer goes through" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-3-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Buyer goes through:</h5>
										<p>Delays in payment and duplicate of payments are routine problems that buyers face 
										</p>
									</div>
								</div>
							</div>
						</div>



						<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Manual Errors" title="Manual Errors" class="img-responsive" src="/wp-content/uploads/2024/08/Copy-of-Asset-9-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Manual Errors - high degree of exceptions:</h5>
										<p>Typically Invoice processing has a high degree of exception handling and is prone to manual errors
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Risk of fraud" title="Risk of fraud" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-6-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Risk of fraud:</h5>
										<p>Loss of reputation and financially draining
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="High costs of processing" title="High costs of processing" class="img-responsive" src="/wp-content/uploads/2024/08/Copy-of-Asset-8-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>High costs of processing:</h5>
										<p>Cost of processing an invoice and training employees 
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="invoice-para">
					<p class="sub-cnt text-center">Magic Invoice, a truly innovative invoice processing system with our proprietary CDR Graph Technology enables you to handle these challenges with ease.</p>
				</div>
			</div>
		</section>
		<!-- Transform your business End -->

		<style>
			@media (max-width: 767px){
				.value-driven-sec.transforms-section .heading p {
					margin: 3rem auto;
				}
			}
		</style>

		<!-- Start -->
		<section class="value-driven-sec transforms-section">
			<div class="container">  
				<div class="heading">
					<h2>The Magic Invoice Way: Email2ERP</h2>
					<p>A complete NO TOUCH Solution</p>
				</div>
				<div class="row value-cnt">

					<div class="col-xs-12 col-sm-12 col-md-6 pull-right">
						<video width="100%" height="100%" autoplay muted loop>
							<source src="https://magicinvoice.ai/images/video/invoice-processing-animation.mp4" type="video/mp4">
						</video>
					</div>
					<div class="col-xs-12 col-sm-12 col-md-6">

						<p>
							Magic Invoice helps to streamline and automate the invoice processing journey. Invoices can be ingested directly from emails and accurate data capture powers the straight through invoice processing. The verification and approval process ensures that the invoice data matches with business data points and automatically routes to the right people at different stages of AP - Account Payable.
						</p>
						<p>
							Magic Invoice APIs provide a seamless integration with ERP, CRM and other core systems making it a zero-touch system from email receipt to payment processing.
						</p>
						<p>
							The core AI algorithms help address the complex scenarios like scanned quality issues, multi-page, multi-line table extraction and innumerable variations depending on the industry, business or type of expense.
						</p>
					</div>

				</div>


			</div>
		</section>

		<!-- End -->


		<!-- magic formula section starts -->
		<section class="block-section lesstime-wrapper">
			<div class="container">
				<div class="magic-content">
					<h2>CDR Graph Technology</h2>
					<h4 class="font-normal">Magic Invoice's CDR (Cognitive Data Relationship) Graph Technology is powered by 5 algorithms:<br> These algorithms make document processing so unbelievably easy that we simply had to call it Magic Invoice.</h4>

					<div class="row competitive-edge">

						<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-2 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Quality Enhancer" title="Contextual Quality Enhancer" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-9-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-10 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Quality Enhancer</h5>
										<p>Our proprietary AI model enhances quality of the documents across multiple quality parameters allowing better extraction accuracy and document coverage 
										</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-2 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Document Identifier" title="Contextual Document Identifier" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-7-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-10 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Document Identifier</h5>
										<p>Our proprietary AI pipeline to intelligently improve, classify/identify invoices from the incoming documents across various formats and quality standards</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-2 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Document Capture" title="Contextual Document Capture" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-11-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-10 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Document Capture</h5>
										<p>Provides an ensemble of AI pipelines to comprehend and capture entities across images and text from visually rich Invoices with highest accuracies, going beyond template based OCRs and rule based RPAs</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-2 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Table Detection" title="Contextual Table Detection" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-5-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-10 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Table Detection</h5>
										<p>Our purpose built deep learning model is trained on various table structures and complexities to provide Multi-Page, Multi-Line capture of table data critical to power the last mile success across various Invoice user journeys</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 last-cnt">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-2 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Document Object" title="Contextual Document Object" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-8-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-10 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Document Object</h5>
										<p>Provides capabilities to build contextual visual segments and identify the nature of semantic and hierarchical relationships between the entities and help define the normalised document schema for consumption</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Accelerate your underwriting Start -->
		<section class="accelerate-underwriting-sec">
			<div class="container">
				<div class="row competitive-edge">
					<h2>Presenting the Magic Invoice Edge</h2>

					<div class="row business-benefits-cnt">
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Automated Process" title="Automated Process" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-7-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Automated Process
									</h3>
									<p>An intelligent solution to fully automate manual, error-prone data entry processes</p>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Scalable Solution" title="Scalable Solution" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-2-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Scalable Solution
									</h3>
									<p>A highly scalable solution to significantly improve processing time, speed and costing</p>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Eliminate Errors" title="Eliminate Errors" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-6-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Eliminate Errors
									</h3>
									<p>Automation of accounts payable to eliminate payment errors and late payments</p>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Operational Efficiency" title="Operational Efficiency" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-5-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Operational Efficiency
									</h3>
									<p>Operation costs reduced by 60% along with real-time processing of invoices</p>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Faster processing" title="Faster processing" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-10-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Faster Processing
									</h3>
									<p>Improve efficiency by reducing invoice processing time by 80%</p>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Human in Loop Capability" title="Human in Loop Capability" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Asset-4-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Human in Loop Capability
									</h3>
									<p>With human in the loop operation, it ensures systematic exception handling which reduces errors and optimises human efforts</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Accelerate your underwriting End -->

		<!-- want-to-learn more section starts -->
		<section class="want-to-learmore">
			<div class="container">
				<div class="inner-more-cnt">
					<h3>The Magic Under the Hood
					</h3>
					<div class="para-main">
						<p>Excellence that is powered by the magic of our capabilities
						</p>
					</div>
					<div class="learn-session-count">
						<div class="row">
							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Ingest" title="Ingest" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-11-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-11-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Ingest
												</h4>
											</div>
											<div class="para">
												<p>Intake of documents through sources such as Emails, Uploads, SFTP, etc.
												</p>
											</div>

										</div>
									</div>
								</div>
							</div>

							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Classify" title="Classify" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-16-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-16-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Classify
												</h4>
											</div>
											<div class="para">
												<p>
													Contextual identification of invoices amongst various types of documents
												</p>
											</div>

										</div>
									</div>
								</div>
							</div>

							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Capture" title="Capture" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-9-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-9-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Capture
												</h4>
											</div>
											<div class="para">
												<p>
													Intelligent and relevant data extraction from the invoices at an entity level, using AI-ML
												</p>
											</div>

										</div>
									</div>
								</div>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Verify" title="Verify" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-12-1-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-12-1-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Verify
												</h4>
											</div>
											<div class="para">
												<p>
													3 way match of captured data with purchase data (P.O, GRN)
												</p>
											</div>

										</div>
									</div>
								</div>
							</div>

							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Approve" title="Approve" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-8-1-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-8-1-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Approve
												</h4>
											</div>
											<div class="para">
												<p>
													Invoice approval setup with configurable approval hierarchy


												</p>
											</div>

										</div>
									</div>
								</div>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Integrate" title="Integrate" data-src="/wp-content/uploads/2024/08/Asset-3-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Asset-3-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Integrate
												</h4>
											</div>
											<div class="para">
												<p>
													Seamless integration with downstream consuming system via APIs


												</p>
											</div>

										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- want-to-learn more section ends -->

		<!-- Start -->
		<section class="value-driven-sec transforms-section docapi-platform">
			<div class="container">  
				<div class="heading">
					<h2>Underlying DOC2API platform</h2>
					<p>An AI powered, cloud-native intelligent document processing platform</p>
				</div>
				<div class="row value-cnt">
					<div class="col-xs-12 col-sm-12 col-md-6">
						<img src="/wp-content/uploads/2023/05/doc2api.jpg" alt="Doc2API" title="Doc2API" class="img-responsive">
					</div>

					<div class="col-xs-12 col-sm-12 col-md-6">

						<p>
							Doc2API captures contextual information from unstructured and semi structured documents. It leverages AI technologies like Computer Vision, ML/Deep learning, NLP to classify, capture, validate, and enrich information from a wide variety of documents across a variety of use cases, business functions and industry verticals.
						</p>
						<p>
							Doc2API, as the name suggests provides consumable APIs for the document type trained through the platform.</p>
						<p>Magic Invoice is powered by the Doc2API platform and its associated capabilities.</p>
					</div>
				</div>
			</div>
		</section>
		<!-- End -->

		<!-- ready section starts -->
		<section class="ready-section">
			<div class="container">
				<div class="row">
					<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
						<div class="heading">
							<h2>Ready when you are!
							</h2>
						</div>
						<div class="para">
							<p>Connect with us and schedule a product demo.
							</p>
						</div>
						<div class="banner-btn find-btn">
							<a class="banner-button find-btn" href="javascript: void(0)" id="talk-to-us-magic">
								TALK TO US 
							</a>
						</div>
					</div>
					<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
						<div class="image">
							<img src="/wp-content/uploads/2024/08/Copy-of-Asset-3-magic.png" alt="Talk to Us" title="Talk to Us" />
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- ready section ends -->
	</div>

	<!-- #global-wrapper -->
	<div id="custom-req-modal3" class="custom-modal-section">
		<div class="custom-modal-content">
			<div class="close-layer">

			</div>
			<span class="custom-close1">×</span>
			<h2>Want to see our products in action? Let our experts help you get started</h2>
			<script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/v2.js"></script>
			<script>
				hbspt.forms.create({
					region: "na1",
					portalId: "2147304",
					formId: "41504c9a-196c-47e4-aac3-57cae60fcf6c"
				});
			</script>
		</div>
	</div>


	<!-- #request demo form-->
	<div id="custom-req-modal-magic-form" class="custom-modal-section">
		<div class="custom-modal-content">
			<div class="close-layer">

			</div>
			<span class="custom-close1">×</span>
			<h2>Magic Invoice</h2>
			<script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/embed/v2.js"></script>
			<script>
				hbspt.forms.create({
					region: "na1",
					portalId: "2147304",
					formId: "6317fb19-093a-4adb-b8c7-d868ac30c56e"
				});
			</script>
		</div>
	</div>

	<script>

		$(".bns-video2").click(function() {
			$(".banner-pop-up2-js").empty();
			$(".banner-pop-up2-js").append($('<div class="modal fade curated-pop-up videoModal" id="banner-pop-up-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content"><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button><div class="modal-body"><iframe width="100%" height="auto" src="https://www.youtube.com/embed/vaOwTNedMwc" class="video" data-videotype="yt" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe></div></div></div></div>'));
			$('.videoModal').on('hide.bs.modal', function(e) {
				var $if = $(e.delegateTarget).find('iframe');
				var src = $if.attr("src");
				$if.attr("src", '/empty.html');
				$if.attr("src", src)
			})
		});
	</script>

	<?php include'apac-footer.php'; ?>
	<!-- magic invoice bg style -->
	<style>
		.na-entire-magic-pg section:nth-child(odd),
		.section.transform-your-business.transforms-section.ready-section {
			background-color: #f5f5f5 !important;
			padding-top: 3.3rem !important;
			padding-bottom: 3.3rem !important;
		}
		.na-entire-magic-pg section:nth-child(even),
		.na-entire-magic-pg section.transform-your-business {
			background-color: #fff !important;
			padding-top: 3.3rem !important;
			padding-bottom: 3.3rem !important;
		}
		.na-entire-magic-pg section.we-love-section {
			background: #12341D !important;
			padding-top: 2rem !important;
			padding-bottom: 2.2rem !important;
		}
		.we-love-section .heading h1 {
			margin-top: 0;
		}
		section.value-driven-sec .row.value-cnt {
			margin-bottom: 0;
		}
		.na-entire-magic-pg section.want-to-learmore {
			padding-bottom: 1rem !important;
		}
		.row.competitive-edge h2 {
			margin-top: 0 !important;
		}
		section.transform-your-business.transforms-section.ready-section {
			padding-bottom: 0 !important;
			padding-top: 2.2rem !important;
		}
		.transform-your-business.transforms-section p.sub-cnt {
			margin-bottom: 0rem;
		}
		footer .footer-shape {
			background-color: #fff !important;
		}
		.ready-section .heading {
			margin-top: 0;
		}
		section.accelerate-underwriting-sec {
			margin-top: 0 !important;
		}
		section.transform-your-business.transforms-section {
			margin-bottom: 0;
		}
		.transform-your-business h2.text-center {
			margin-top: 0;
		}
		.inner-cnt {
			min-height: 17.5rem;
		}
		.na-entire-magic-pg section.accelerate-underwriting-sec {
			padding-bottom: 3rem !important;
		}

		@media (max-width: 991px) {
			.transform-your-business h2.text-center {
				margin-top: 0;
			}
			.lesstime-wrapper .competitive-edge .endless-content p {
				min-height: auto;
			}
			section.lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: 100% !important;
				height: 100% !important;
				margin-bottom: 4rem;
			}
			.inner-cnt {
				min-height: 22rem;
			}
			.na-entire-magic-pg section.accelerate-underwriting-sec {
				padding-bottom: 3rem !important;
			}
			.transforms-section p.sub-cnt {
				width:100%;
			}
		}
		@media (max-width: 767px) {
			footer .footer-shape {
				background-color: transparent !important;
			}
			.na-entire-magic-pg section:nth-child(odd),
			.section.transform-your-business.transforms-section.ready-section {
				padding-top: 2.5rem !important;
				padding-bottom: 2.5rem !important;
			}
			.na-entire-magic-pg section:nth-child(even),
			.na-entire-magic-pg section.transform-your-business {
				padding-top: 2.5rem !important;
				padding-bottom: 2.5rem !important;
			}
		
			.under {
				min-height: auto !important;
				margin-top: 1rem;
				margin-bottom: 1rem;
			}
			.transform-your-business .magic-art {
				margin-bottom: 1rem;
			}
			.page-id-11245 .value-driven-sec .pull-right {
				display: none;
			}
			.value-driven-sec.transforms-section .heading p {
				margin: 1rem auto 1.5rem;
			}
			.page-id-11643 .lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: auto !important;
			}
			.value-driven-sec .pull-right {
				display: none;
			}
			.we-love-section .image img {
				margin-top: 0 !important;
			}

			.transform-your-business .magic-art {
				min-height: auto;
			}
			section.lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: 100% !important;
			}
		}
	</style>
	<!-- magic invoice bg style end-->	
	<?php } ?>

	<!-- magic invoice apac end-->

	<!-- magic invoice na starts-->
	<?php
	global $post;
	if( $post->ID == 12940) { ?>
	<?php include "naheader.php" ?>

	<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic.css?load=68" rel="stylesheet">
	<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic-sub.css?ls=8" rel="stylesheet">
	<link href="<?php echo get_bloginfo( 'template_directory' );?>/assets/css/magic-sub-2.css?qs=3" rel="stylesheet">
	<style>
	    section.transform-your-business h2, .transforms-section .heading h2, .block-section .magic-content h2, .work-content h2, section.accelerate-underwriting-sec h3, .analyst-section .heading h2, section.want-to-learmore .inner-more-cnt h3, .ready-section .heading h2 {
			color: #21552F !important;
			font-weight: 400 !important;
		}
		.we-love-section .heading h1{
			color:#fff;
		}
		.ready-section .para p{
			text-align: left;
		}
		section.value-driven-sec .row.value-cnt {
			margin-bottom: 0rem;
		}
		section.want-to-learmore .inner-more-cnt p{
			text-align: left;
		}
		.lesstime-wrapper .row.competitive-edge .magic-art{
			height: 28rem;
		}
		.transforms-section h3.pro-tit{
			font-size: 1.15rem;
			color: #000 !important;
		}
		.Endless-details .endless-image img{
			height:5rem !important;
		}
		.col-sm-4.col-md-2.col-xs-6.progress-percent {
			width: 19.5%;

		}
		.we-love-section .banner-btn .banner-button:hover{

			color: #2c1b53 !important;
		}
		.howworks-circle .container.work-section{
			width: 100% !important;
		}

		.we-love-section .para p{
			color: #fff!important;
			margin-bottom: 2rem;
		}
		.circle_story_item li h3 {
			padding: 0 1.5rem;
		}
		.circle_story_item._the_circle_story_content li.circle_story_4 h3 {
			padding-right: 3rem;
		}
		.analyst-section .heading h2:nth-child(1) {
			display: block;
		}
		section.analyst-section.accelerate-your-underwriting {
			padding: 0;
		}
		.ready-section .heading h2 {
			margin: 0;
		}
		.analyst-section .heading h2 {
			font-weight: 500;
		}
		.outer_circle ul li{
			z-index: 99;
		}
		.heading {
			text-align: center;
		}
		.progress {
			margin-bottom: 0;
		}
		section.value-driven-sec img {
			width: 80%;
		}
		/* 	.lesstime-wrapper .inner-image-2 img {
		margin: -7.5rem auto 0;
		} */
		/* 	.bottom-cnt {
		position: relative;
		top: -15rem;
		} */
		.row.competitive-edge p {
			width: 80%;
			margin: 0 auto;
		}
		.transforms-section .progress {
			width: 14rem;
		}
		.col-sm-4.col-md-4.col-xs-6.progress-percent {
			width: 16%;
		}
		.we-love-section .left-content {
			margin-top: 0;
		}
		.we-love-section .image img {
			height: auto;
		}
		.inner_circle.inner-icon img {
			top: 6rem;
			left: 6.5rem;
			width: 60%;
		}
		.we-love-section {
			margin-top:8.5rem !important;
		}
		@media(max-width: 991px){
			.col-sm-4.col-md-2.col-xs-6.progress-percent {
				width: 33.3%;
			}
		}
		@media(max-width: 767px){
			.bottom-cnt {
				position: relative;
				top: 0;
			}
			.lesstime-wrapper .inner-image img {
				margin: 3.5rem auto 0;
			}
			.na-entire-magic-pg section.we-love-section{
				padding-left:0 !important;
			}
		}
	</style>

	<style>
		section.want-to-learmore .card-learn-more {
			margin-top: 0;
		}
		section.want-to-learmore .inner-more-cnt .para-main p{
			margin-bottom: 2rem;
		}
		.block-section .magic-content h4.font-normal{
			margin-top: 2.25rem;
			margin-bottom: 2.5rem;
		}
		.transform-your-business h2.text-center {
			margin: 1rem 0;
		}
		.ready-section .button {
			margin-top: 3rem;
		}
		.we-love-section .heading h1{
			font-weight: 400;
		}
		.we-love-section .para p{
			width: 78%;
		}
		.ready-section .para p{
			color:#000;
		}
		section.want-to-learmore .inner-more-cnt img{
			float: none;
			object-fit: contain;
		}
		section.accelerate-underwriting-sec {
			padding-bottom: 4rem !important;
		}
		section.accelerate-underwriting-sec .endless-content p{
			text-align: center;
			width: 90%;
			margin: 0 auto;
		}
		.Endless-details{
			display: block;

		}
		section.accelerate-underwriting-sec .endless-image img{
			margin: 0 auto;
		}
		section.accelerate-underwriting-sec h3{
			font-size: 2rem;
			color: #AE7F2E !important;
			margin-bottom: 1rem;
		}
		.row.business-benefits-cnt {
			margin-top: 1rem;
		}
		.accelerate-underwriting-sec {
			margin-top: 1rem !important;
			text-align: center;
		}
		.lesstime-wrapper .row.competitive-edge {
			margin-top: 2rem;
		}
		.lesstime-wrapper .row.competitive-edge .magic-art {
			height: 15rem;
		}

		section.block-section.lesstime-wrapper h4{
			line-height: 1.8;
		}
		section.block-section.lesstime-wrapper{
			padding: 1.5rem 0rem 0;
		}
		section.value-driven-sec.transforms-section{
			padding: 0;
		}
		.value-driven-sec .heading h3{
			text-align: center;
			margin-bottom: 2.5rem;
		}
		.value-driven-sec .heading h2{
			margin-bottom: 2rem;
		}
		.we-love-section .left-content {
			margin-top: 1rem;
		}
		.transforms-section p.invoice-process{
			margin: 2.5rem auto 3rem !important;
		}
		section.transform-your-business.transforms-section.ready-section {
			text-align: center;
			margin: 0;
		}
		section.transform-your-business.transforms-section {
			margin: 2rem 0 1rem;
		}
		.transform-your-business .magic-art {
			margin: 0rem 0 0.5rem;
			min-height: 14rem;
		}
		iframe.video {
			border: 0;
			width: 100%;
			padding: 0;
			margin: 0;
			height: 25rem;
		}
		.modal-dialog {
			width: 50%;
			margin: 10rem auto;
		}	
		.modal-open header {
			z-index: -1;
		}
		#req-demo .modal-dialog {
			width: 70%;
		}
		.curated-pop-up .modal-content {
			border-radius: 0;
			box-sizing: content-box;
			box-shadow: none;
			background: #337ab7;
		}
		.curated-pop-up button.close {
			position: absolute;
			right: -1.4rem;
			top: -1rem;
			background: #337ab7;
			width: 2.5rem;
			height: 2.5rem;
			z-index: 1000;
			opacity: 1;
			text-shadow: unset;
			color: #fff;
			border-radius: 100%;
		}
		button.close span {
			font-size: 2.2rem;
			line-height: 1.2;
			font-weight: normal;
			position: relative;
			top: -0.45rem;
		}
		.curated-pop-up .modal-body {
			padding: .5rem;
			background: #fff;
			border: .2rem solid #337ab7;
			margin: 0;
		}
		.modal-content {
			margin: auto;
			display: block;
			width: 85%;
			max-width: 70rem;
		}
		section.want-to-learmore .inner-more-cnt h4{
			font-weight: 400;
		}
		.we-love-section {
			margin: 11.5rem 0 0;
		}
		.transform-your-business.transforms-section p.sub-cnt {
			margin: 1.5rem auto 2rem;
		}
		.value-driven-sec.transforms-section .heading p {
			text-align: center;
			color: #2c1b55;
			margin: 2.5rem auto 3.5rem;
		}
		.lesstime-wrapper .competitive-edge .endless-content p {
			padding: 2rem 0 0;
		}
		.row.competitive-edge h2 {
			margin-bottom: 2.5rem;
		}
		.inner-cnt {
			min-height: 16rem;
		}
		section.accelerate-underwriting-sec {
			margin-top: 1rem 0 4rem;
			padding: 1rem 0 4rem !important;
		}
		@media(max-width: 991px){
			section.transform-your-business h2{
				margin-bottom: 2rem;
			}
			.Endless-details{
				margin-top: 1rem;
			}
			.magic-content {
				margin-top: 2rem !important;
			}
			.transform-your-business .magic-art {
				margin: 0;
				min-height: 16rem;
			}
			/* 		.value-driven-sec {
			padding: 0rem 1.5rem 0 !important;
		} */
			section.transform-your-business{
				padding: 0;
			}
			.transform-your-business h2.text-center {
				margin: 1rem 0 1rem;
			}
			.block-section.lesstime-wrapper br {
				display: block;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				height: 17rem;
			}
			.accelerate-underwriting-sec h2{
				font-weight: 400 !important;
			}
			.modal-content{
				width: 100%;
			}
			iframe.video{
				height: 21rem;
			}

			.under {
				min-height: 11rem;
			}
			section.accelerate-underwriting-sec {
				padding: 9rem 0 0 !important;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				height: 20rem !important;
			}
		}
		@media (max-width: 767px){
			section.want-to-learmore .learn-session-count .image img{
				width: 60%;
				float: right;
			}
			section.want-to-learmore .learn-session-count .image{
				margin-top: 1rem;
			}
			section.want-to-learmore .card-learn-more {
				margin-top: 1rem !important;
			}
			section.want-to-learmore .inner-more-cnt .learn-session-count p {
				margin-bottom: 2rem !important;
			}
			.we-love-section .heading h1 {
				font-size: 2.2rem;
			}
			.modal-dialog {
				width: 90%;
				margin: 10rem auto;
			}
			iframe.video {
				height: 18rem;
			}
			.we-love-section {
				padding: 0 !important;
			}
			.we-love-section .para p{
				width: 100%;
			}
			.we-love-section .image {
				margin-top: 3rem;
			}
			.transforms-section p.sub-cnt{
				width: 100%;
			}
			section.transform-your-business.transforms-section.ready-section{
				padding: 0 !important;
			}
			section.transform-your-business.transforms-section {
				margin: 1rem 0 0rem;
			}
			.transform-your-business .endless-image img{
				margin: 0 auto;
			}
			.Endless-details {
				margin-top: 0;
			}
			.value-driven-sec .heading h2{
				font-size: 2.2rem !important;
			}
			section.value-driven-sec h3{
				font-size: 1.75rem;
			}
			.value-driven-sec .pull-right {
				margin-bottom: 2rem;
			}
			section.value-driven-sec .row.value-cnt {
				margin-bottom: 0rem;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				height: auto;
			}
			section.accelerate-underwriting-sec {
				margin-top: 0rem !important;
				padding: 0;
			}
			.lesstime-wrapper .competitive-edge .endless-content h5{
				font-size: 1.75rem;
			}
			section.accelerate-underwriting-sec h3 {
				font-size: 1.75rem;
			}
			section.accelerate-underwriting-sec {
				padding-bottom: 1.5rem !important;
			}
			section.value-driven-sec .row.value-cnt p {
				color: #000;
				font-weight: 400;
				margin-top: 2rem;
			}
			.value-driven-sec .heading h3{
				margin-bottom: 1.5rem;
			}
			section.want-to-learmore .inner-more-cnt h3 {
				font-size: 2.2rem;
				margin: 1rem 0 0;
			}
			section.want-to-learmore .inner-more-cnt h4{
				font-size: 1.75rem;
			}
			.block-section .magic-content h2:nth-child(1){
				font-weight: 400 !important;
			}
			section.want-to-learmore {
				padding: 1rem 0 0 !important;
			}
			.ready-section {
				padding: 0 0 2rem;
			}
			.ready-section .para {
				margin-top: 1rem;
			}
			/* 				.ready-section .image img {
			width: auto;
		} */
			.ready-section .heading {
				margin-top: 0;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				height: 100% !important;
				margin-bottom: 1.5rem;
			}
			section.accelerate-underwriting-sec {
				padding: 3rem 0 0 !important;
			}
		}

	</style>
	<div class="na-entire-magic-pg">
		<!-- we love section starts -->
		<!--Banner section start-->
		<section class="we-love-section">
			<div class="container">
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
						<div class="left-content">
							<div class="heading">
								<h1>Introducing the World's First NO TOUCH Invoice Processing with CDR Graph Technology<sup>TM</sup>
								</h1>
							</div>
							<div class="para">
								<p>It makes document processing so unbelievably easy, we had to call it Magic Invoice. </p>
							</div>
							<div class="banner-btn">
								<a class="banner-button" href="javascript:void(0)" id="request-demo-magic">TALK To US</a>
							</div>
						</div>
					</div>
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
						<div class="image">
							<picture>
								<source media="(max-width:767px)" srcset="/wp-content/uploads/2024/08/Magic-invoice.png">			 
								<img src="/wp-content/uploads/2024/08/Magic-invoice.png" alt="Magic invoice" title="Magic invoice">
							</picture>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- we love section ends -->

		<!-- Transform your business satrt -->
		<section class="transform-your-business transforms-section" style="margin-top: 0;">
			<div class="container">
				<div class="row">
					<h2 class="text-center">Invoice Processing Challenges</h2>
					<p class="sub-cnt text-center invoice-process">In today’s increasingly complex world with multitude of industries and processes within them, there are several challenges that arise while processing an invoice.</p>
					<div class="inner-cnt">
						<!--1st Box -->
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Complexity" title="Complexity" class="img-responsive" src="/wp-content/uploads/2024/08/Complexity.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Complexity:</h5>
										<p>Industry specific invoicing: Invoice can be multi-line or multi-page depending on industries 
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Variations and Quality" title="Variations and Quality" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-2-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Variations and Quality:</h5>
										<p>Vendor variations of invoices and low quality makes it difficult to process
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Buyer goes through" title="Buyer goes through" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-3-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Buyer goes through:</h5>
										<p>Delays in payment and duplicate of payments are routine problems that buyers face 
										</p>
									</div>
								</div>
							</div>
						</div>



						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Manual Errors" title="Manual Errors" class="img-responsive" src="/wp-content/uploads/2024/08/Copy-of-Asset-9-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Manual Errors - high degree of exceptions:</h5>
										<p>Typically Invoice processing has a high degree of exception handling and is prone to manual errors
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Risk of fraud" title="Risk of fraud" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-6-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Risk of fraud:</h5>
										<p>Loss of reputation and financially draining
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="High costs of processing" title="High costs of processing" class="img-responsive" src="/wp-content/uploads/2024/08/Copy-of-Asset-8-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>High costs of processing:</h5>
										<p>Cost of processing an invoice and training employees 
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="invoice-para">
					<p class="sub-cnt text-center">Magic Invoice, a truly innovative invoice processing system with our proprietary CDR Graph Technology enables you to handle these challenges with ease.</p>
				</div>
			</div>
		</section>
		<!-- Transform your business End -->

		<style>
			@media (max-width: 767px){
				.value-driven-sec.transforms-section .heading p {
					margin: 3rem auto;
				}
			}
		</style>

		<!-- Start -->
		<section class="value-driven-sec transforms-section">
			<div class="container">  
				<div class="heading">
					<h2>The Magic Invoice Way: Email2ERP</h2>
					<p>A complete NO TOUCH Solution</p>
				</div>
				<div class="row value-cnt">

					<div class="col-xs-12 col-sm-6 col-md-6 pull-right">
						<video width="100%" height="100%" autoplay muted loop>
							<source src="https://magicinvoice.ai/images/video/invoice-processing-animation.mp4" type="video/mp4">
						</video>
					</div>
					<div class="col-xs-12 col-sm-6 col-md-6">

						<p>
							Magic Invoice helps to streamline and automate the invoice processing journey. Invoices can be ingested directly from emails and accurate data capture powers the straight through invoice processing. The verification and approval process ensures that the invoice data matches with business data points and automatically routes to the right people at different stages of AP - Account Payable.
						</p>
						<p>
							Magic Invoice APIs provide a seamless integration with ERP, CRM and other core systems making it a zero-touch system from email receipt to payment processing.
						</p>
						<p>
							The core AI algorithms help address the complex scenarios like scanned quality issues, multi-page, multi-line table extraction and innumerable variations depending on the industry, business or type of expense.
						</p>
					</div>

				</div>


			</div>
		</section>

		<!-- End -->


		<!-- magic formula section starts -->
		<section class="block-section lesstime-wrapper">
			<div class="container">
				<div class="magic-content">
					<h2>CDR Graph Technology</h2>
					<h4 class="font-normal">Magic Invoice's CDR (Cognitive Data Relationship) Graph Technology is powered by 5 algorithms:<br> These algorithms make document processing so unbelievably easy that we simply had to call it Magic Invoice.</h4>

					<div class="row competitive-edge">

						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Quality Enhancer" title="Contextual Quality Enhancer" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-9-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Quality Enhancer</h5>
										<p>Our proprietary AI model enhances quality of the documents across multiple quality parameters allowing better extraction accuracy and document coverage 
										</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Document Identifier" title="Contextual Document Identifier" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-7-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Document Identifier</h5>
										<p>Our proprietary AI pipeline to intelligently improve, classify/identify invoices from the incoming documents across various formats and quality standards</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Document Capture" title="Contextual Document Capture" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-11-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Document Capture</h5>
										<p>Provides an ensemble of AI pipelines to comprehend and capture entities across images and text from visually rich Invoices with highest accuracies, going beyond template based OCRs and rule based RPAs</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 magic-art">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Table Detection" title="Contextual Table Detection" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-5-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Table Detection</h5>
										<p>Our purpose built deep learning model is trained on various table structures and complexities to provide Multi-Page, Multi-Line capture of table data critical to power the last mile success across various Invoice user journeys</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 last-cnt">
							<div class="Endless-details">
								<div class="col-xs-12 col-sm-3 col-md-3 col-lg-3">
									<div class="endless-image">
										<img alt="Contextual Document Object" title="Contextual Document Object" class="img-responsive" src="/wp-content/uploads/2024/08/Asset-8-magic.png">
									</div>
								</div>
								<div class="col-xs-12 col-sm-9 col-md-9 col-lg-9">
									<div class="endless-content">
										<h5>Contextual Document Object</h5>
										<p>Provides capabilities to build contextual visual segments and identify the nature of semantic and hierarchical relationships between the entities and help define the normalised document schema for consumption</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Accelerate your underwriting Start -->
		<section class="accelerate-underwriting-sec">
			<div class="container">
				<div class="row competitive-edge">
					<h2>Presenting the Magic Invoice Edge</h2>

					<div class="row business-benefits-cnt">
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Automated Process" title="Automated Process" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-7-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Automated Process
									</h3>
									<p>An intelligent solution to fully automate manual, error-prone data entry processes</p>
								</div>
							</div>
						</div>

						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Scalable Solution" title="Scalable Solution" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-2-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Scalable Solution
									</h3>
									<p>A highly scalable solution to significantly improve processing time, speed and costing</p>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Eliminate Errors" title="Eliminate Errors" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-6-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Eliminate Errors
									</h3>
									<p>Automation of accounts payable to eliminate payment errors and late payments</p>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Operational Efficiency" title="Operational Efficiency" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-5-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Operational Efficiency
									</h3>
									<p>Operation costs reduced by 60% along with real-time processing of invoices</p>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Faster processing" title="Faster processing" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Copy-of-Asset-10-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Faster Processing
									</h3>
									<p>Improve efficiency by reducing invoice processing time by 80%</p>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 inner-cnt">
							<div class="Endless-details">

								<div class="endless-image">
									<img alt="Human in Loop Capability" title="Human in Loop Capability" class="img-responsive ls-is-cached" src="/wp-content/uploads/2024/08/Asset-4-magic.png">
								</div>


								<div class="endless-content">
									<h3>
										Human in Loop Capability
									</h3>
									<p>With human in the loop operation, it ensures systematic exception handling which reduces errors and optimises human efforts</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Accelerate your underwriting End -->

		<!-- want-to-learn more section starts -->
		<section class="want-to-learmore">
			<div class="container">
				<div class="inner-more-cnt">
					<h3>The Magic Under the Hood
					</h3>
					<div class="para-main">
						<p>Excellence that is powered by the magic of our capabilities
						</p>
					</div>
					<div class="learn-session-count">
						<div class="row">
							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Ingest" title="Ingest" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-11-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-11-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Ingest
												</h4>
											</div>
											<div class="para">
												<p>Intake of documents through sources such as Emails, Uploads, SFTP, etc.
												</p>
											</div>

										</div>
									</div>
								</div>
							</div>

							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Classify" title="Classify" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-16-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-16-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Classify
												</h4>
											</div>
											<div class="para">
												<p>
													Contextual identification of invoices amongst various types of documents
												</p>
											</div>

										</div>
									</div>
								</div>
							</div>

							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Capture" title="Capture" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-9-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-9-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Capture
												</h4>
											</div>
											<div class="para">
												<p>
													Intelligent and relevant data extraction from the invoices at an entity level, using AI-ML
												</p>
											</div>

										</div>
									</div>
								</div>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Verify" title="Verify" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-12-1-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-12-1-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Verify
												</h4>
											</div>
											<div class="para">
												<p>
													3 way match of captured data with purchase data (P.O, GRN)
												</p>
											</div>

										</div>
									</div>
								</div>
							</div>

							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Approve" title="Approve" data-src="/wp-content/uploads/2024/08/Copy-of-Asset-8-1-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Copy-of-Asset-8-1-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Approve
												</h4>
											</div>
											<div class="para">
												<p>
													Invoice approval setup with configurable approval hierarchy


												</p>
											</div>

										</div>
									</div>
								</div>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 under">
								<div class="card-learn-more">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 column-image">
										<div class="image">
											<img alt="Integrate" title="Integrate" data-src="/wp-content/uploads/2024/08/Asset-3-magic.png" class="img-responsive lazyload" src="/wp-content/uploads/2024/08/Asset-3-magic.png">
										</div>
									</div>
									<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
										<div class="content">
											<div class="heading">
												<h4>Integrate
												</h4>
											</div>
											<div class="para">
												<p>
													Seamless integration with downstream consuming system via APIs


												</p>
											</div>

										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- want-to-learn more section ends -->

		<!-- Start -->
		<section class="value-driven-sec transforms-section docapi-platform">
			<div class="container">  
				<div class="heading">
					<h2>Underlying DOC2API platform</h2>
					<p>An AI powered, cloud-native intelligent document processing platform</p>
				</div>
				<div class="row value-cnt">
					<div class="col-xs-12 col-sm-6 col-md-6">
						<img src="/wp-content/uploads/2023/05/doc2api.jpg" alt="Doc2API" title="Doc2API" class="img-responsive">
					</div>

					<div class="col-xs-12 col-sm-6 col-md-6">

						<p>
							Doc2API captures contextual information from unstructured and semi structured documents. It leverages AI technologies like Computer Vision, ML/Deep learning, NLP to classify, capture, validate, and enrich information from a wide variety of documents across a variety of use cases, business functions and industry verticals.
						</p>
						<p>
							Doc2API, as the name suggests provides consumable APIs for the document type trained through the platform.</p>
						<p>Magic Invoice is powered by the Doc2API platform and its associated capabilities.</p>
					</div>
				</div>
			</div>
		</section>
		<!-- End -->

		<!-- ready section starts -->
		<section class="ready-section">
			<div class="container">
				<div class="row">
					<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
						<div class="heading">
							<h2>Ready when you are!
							</h2>
						</div>
						<div class="para">
							<p>Connect with us and schedule a product demo.
							</p>
						</div>
						<div class="banner-btn find-btn">
							<a class="banner-button find-btn"  href="javascript: void(0)" id="talk-to-us-magic">
								Talk To Us  
							</a>
						</div>
					</div>
					<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
						<div class="image">
							<img src="/wp-content/uploads/2024/08/Copy-of-Asset-3-magic.png" alt="Talk to Us" title="Talk to Us" />
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- ready section ends -->
	</div>

	<!-- #global-wrapper -->
	<div id="custom-req-modal3" class="custom-modal-section">
		<div class="custom-modal-content">
			<div class="close-layer">

			</div>
			<span class="custom-close1">×</span>
			<h2>Want to see our products in action? Let our experts help you get started</h2>
			<script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/v2.js"></script>
			<script>
				hbspt.forms.create({
					region: "na1",
					portalId: "2147304",
					formId: "41504c9a-196c-47e4-aac3-57cae60fcf6c"
				});
			</script>
		</div>
	</div>


	<!-- #request demo form-->
	<div id="custom-req-modal-magic-form" class="custom-modal-section">
		<div class="custom-modal-content">
			<div class="close-layer">

			</div>
			<span class="custom-close1">×</span>
			<h2>Magic Invoice</h2>
			<script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/embed/v2.js"></script>
			<script>
				hbspt.forms.create({
					region: "na1",
					portalId: "2147304",
					formId: "a21ee884-e0aa-47d1-90ef-cb1ca5e9b3df"
				});
			</script>
		</div>
	</div>

	<script>

		$(".bns-video2").click(function() {
			$(".banner-pop-up2-js").empty();
			$(".banner-pop-up2-js").append($('<div class="modal fade curated-pop-up videoModal" id="banner-pop-up-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content"><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button><div class="modal-body"><iframe width="100%" height="auto" src="https://www.youtube.com/embed/vaOwTNedMwc" class="video" data-videotype="yt" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe></div></div></div></div>'));
			$('.videoModal').on('hide.bs.modal', function(e) {
				var $if = $(e.delegateTarget).find('iframe');
				var src = $if.attr("src");
				$if.attr("src", '/empty.html');
				$if.attr("src", src)
			})
		});
	</script>

	<?php include'apac-footer.php'; ?>
	<!-- magic invoice bg style -->
	<style>
		.na-entire-magic-pg section:nth-child(odd),
		.section.transform-your-business.transforms-section.ready-section {
			background-color: #f5f5f5 !important;
			padding-top: 3.3rem !important;
			padding-bottom: 3.3rem !important;
		}
		.na-entire-magic-pg section:nth-child(even),
		.na-entire-magic-pg section.transform-your-business {
			background-color: #fff !important;
			padding-top: 3.3rem !important;
			padding-bottom: 3.3rem !important;
		}
		.na-entire-magic-pg section.we-love-section {
			background: #12341D !important;
			padding-top: 2rem !important;
			padding-bottom: 2.2rem !important;
		}
		.we-love-section .heading h1 {
			margin-top: 0;
		}
		section.value-driven-sec .row.value-cnt {
			margin-bottom: 0;
		}
		.na-entire-magic-pg section.want-to-learmore {
			padding-bottom: 1rem !important;
		}
		.row.competitive-edge h2 {
			margin-top: 0 !important;
		}
		section.transform-your-business.transforms-section.ready-section {
			padding-bottom: 0 !important;
			padding-top: 2.2rem !important;
		}
		.transform-your-business.transforms-section p.sub-cnt {
			margin-bottom: 0rem;
		}
		footer .footer-shape {
			background-color: #fff !important;
		}
		.ready-section .heading {
			margin-top: 0;
		}
		section.accelerate-underwriting-sec {
			margin-top: 0 !important;
		}
		section.transform-your-business.transforms-section {
			margin-bottom: 0;
		}
		.transform-your-business h2.text-center {
			margin-top: 0;
		}
		.inner-cnt {
			min-height: 20rem;
		}
		.na-entire-magic-pg section.accelerate-underwriting-sec {
			padding-bottom: 1rem !important;
		}

		@media (max-width: 991px) {
			.transform-your-business h2.text-center {
				margin-top: 0;
			}
			.lesstime-wrapper .competitive-edge .endless-content p {
				min-height: auto;
			}
			section.lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: 23rem !important;
			}
			.inner-cnt {
				min-height: 22rem;
			}
			.na-entire-magic-pg section.accelerate-underwriting-sec {
				padding-bottom: 3rem !important;
			}
			.transforms-section p.sub-cnt {
				width:100%;
			}
		}
		@media (max-width: 767px) {
			footer .footer-shape {
				background-color: transparent !important;
			}
			.na-entire-magic-pg section:nth-child(odd),
			.section.transform-your-business.transforms-section.ready-section {
				padding-top: 2.5rem !important;
				padding-bottom: 2.5rem !important;
			}
			.na-entire-magic-pg section:nth-child(even),
			.na-entire-magic-pg section.transform-your-business {
				padding-top: 2.5rem !important;
				padding-bottom: 2.5rem !important;
			}
			.na-entire-magic-pg section.we-love-section {
				padding-top: 0 !important;
			}
			.under {
				min-height: auto !important;
				margin-top: 1rem;
				margin-bottom: 1rem;
			}
			.transform-your-business .magic-art {
				margin-bottom: 1rem;
			}
			.page-id-11245 .value-driven-sec .pull-right {
				display: none;
			}
			.value-driven-sec.transforms-section .heading p {
				margin: 1rem auto 1.5rem;
			}
			.page-id-11643 .lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: auto !important;
			}
			.value-driven-sec .pull-right {
				display: none;
			}
			.we-love-section .image img {
				margin-top: 0 !important;
			}

			.transform-your-business .magic-art {
				min-height: auto;
			}
			section.lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: 100% !important;
			}
		}
	</style>
	<!-- magic invoice bg style end-->	
	<?php } ?>

	<!-- magic invoice na end-->


	<!-- new color change starts -->
	<style>
		h1 {
			color: #f82774 !important;
		}
		/* 	.we-love-section .para p, section.value-driven-sec ul li, section.transform-your-business ul li, .transforms-section p.sub-cnt, .transforms-section h3.pro-tit, .block-section .magic-content h4.font-normal, .lesstime-wrapper .magic-content h3.font-normal, .lesstime-wrapper .competitive-edge .endless-content p, .work-content p, .circle_story_item li p, section.accelerate-underwriting-sec p, section.accelerate-underwriting-sec .endless-content p, section.want-to-learmore .inner-more-cnt p a, .lesstime-wrapper .bottom-cnt, section.want-to-learmore .button-div a,  .lesstime-wrapper .competitive-edge .endless-content h5, .circle_story_item li h3, .howworks-circle .circle_story_8 h3, section.want-to-learmore .inner-more-cnt h4 {
		color: #000 !important;
		} */
		section.transform-your-business:after, .lesstime-wrapper:after, section.howworks-circle:after, section.want-to-learmore:before{
			display: none;
		}
		section.transform-your-business, .transforms-section, .block-section, .howworks-circle, section.accelerate-underwriting-sec, .analyst-section, section.want-to-learmore, .ready-section{
			background: transparent !important;
		}
		.we-love-section {
			margin: 8.5rem 0 2rem;
			padding: 0;
		}
		section.transform-your-business, .value-driven-sec, .accelerate-underwriting-sec {
			padding: 1.5rem 0 0;
		}
		.transforms-section{
			padding: 2.5rem 0 0;
		}
		.magic-content {
			margin-top: 0;
		}
		.work-content {
			padding: 2rem 7rem 4rem;
		}
		.block-section {
			padding: 1rem 2rem 0;
		}
		section.want-to-learmore {
			padding: 0;
		}
		.accelerate-your-underwriting{
			border: 0 !important;
		}
		section.want-to-learmore {
			padding: 2rem 0 1rem 0;
		}
		.page-id-11245 section.want-to-learmore {
			padding: 1.5rem 0 1rem 0;
		}
		.lesstime-wrapper .bottom-cnt p {
			color: #000;
			font-size: 1.15rem;
			text-align: center;
		}
		section.accelerate-underwriting-sec {
			margin-top: 0rem;
		}
		section.accelerate-underwriting-sec .endless-content p {
			font-size: 1.15rem !important;
			color: #000;
			margin-bottom: 0;
		}
		.analyst-section .slider-item {
			width: 90%;
		}
		.analyst-section .slide-arrow ul li:nth-child(1) {
			left: 1rem;
		}
		.analyst-section .slide-arrow ul li:nth-child(2) {
			right: 1rem;
		}
		.rel-slide-icon li img {
			width: 2rem;
		}
		.analyst-slider-parent{
			max-width:90%;
			margin: 0 auto;
		}
		.analyst-section .slick-list.draggable{
			overflow:hidden !important;
		}
		.analyst-section .slider-item .para p:nth-child(2) {
			margin-top:0 !important;
		}
		.analyst-section .slider-item .para p {
			padding-bottom: 1rem;
		}
		.analyst-section .slider-item  {
			min-height:32rem;
		}
		/* circle animate section */
		.outer_content {
			min-height: 14rem;
			max-height: 14rem;
		}
		li.circle_story_5 {
			bottom: 1.05rem;
			left: 21.7rem !important;
		}
		section.accelerate-underwriting-sec {
			margin-top: 0rem;
			padding: 1rem 0 4rem;
		}
		@media (max-width: 1100px) and (min-width: 768px) {
			.circle_story_item._the_circle_story_content li.circle_story_4 {
				bottom: 6.5rem;
			}
			.circle_story_item._the_circle_story_content li.circle_story_5 {
				bottom: 1rem;
			}	
			li.circle_story_6 {
				left: -3rem;
			}		

		}

		@media (max-width: 1024px) {
			section.accelerate-underwriting-sec {
				margin-top: 0;
			}
			li.circle_story_6 {
				left: 5.55rem;
			}
		}
		@media (max-width: 991px) {
			section.accelerate-underwriting-sec {
				padding: 6rem 0 0;
			}
			.outer_content {
				min-height: 100%;
				max-height: 100%;
			}
		}
		@media(max-width: 767px){
			.Endless-details {
				display: block;
			}
			.we-love-section {
				margin-top: 8rem !important;
			}
			.work-content {
				padding: 2rem;
			}
			.analyst-section .slide-arrow ul li:nth-child(1) {
				left: -1rem;
			}
			.analyst-section .slide-arrow ul li:nth-child(2) {
				right: -1rem;
			}
			section.want-to-learmore {
				padding: 0 !important;
			}
			section.accelerate-underwriting-sec .endless-content p{
				width: 55%;
			}
			.ready-section {
				padding: 2rem 0 4rem;
			}
			.inner-cnt {
				min-height: 8rem;
			}
			section.accelerate-underwriting-sec .endless-image img {
				margin: 1rem auto;
			}
			.magic-art .Endless-details, .last-cnt .Endless-details{
				display: block;
			}
			section.accelerate-underwriting-sec {
				padding: 0;
			}
			section.accelerate-underwriting-sec {
				margin-top: 0 !important;
			}
			section.accelerate-underwriting-sec .endless-content p {
				width: 100%;
			}
			.page-id-14 .Endless-details {
				display: flex;
			}
			.value-driven-sec {
				padding: 2rem 1.5rem 1rem !important;
			}
		}
		/*-- font style --*/
		p, .we-love-section .para p, .ready-section .para p, .lesstime-wrapper .competitive-edge .endless-content p, section.accelerate-underwriting-sec .endless-content p, section.want-to-learmore .inner-more-cnt .learn-session-count p, section.want-to-learmore .inner-more-cnt p a{
			font-size: 1.3rem !important;
		}
		.transform-your-business.transforms-section p.sub-cnt, .value-driven-sec.transforms-section .heading p, .block-section .magic-content h4.font-normal, section.want-to-learmore .inner-more-cnt .para-main p, .row.competitive-edge p, .heading p, .work-content p {
			font-size: 1.45rem !important;
		}
		.under {
			min-height: 15rem;
		}
		/* 				.transforms-section h3.pro-tit br {
		display: none;
		} */
		.col-xs-12.col-sm-6.col-md-6.col-lg-6.magic-art:last-child {
			height: 10rem;
		}
		.block-section .magic-content h4.font-normal {
			line-height: 1.5;
		}
		@media (max-width : 991px){
			section.transform-your-business ul {
				left: 5rem;
			}
			section.value-driven-sec img {
				width: 100%;
			}
			.block-section .magic-content h4.font-normal {
				width: 100%;
			}
			.magic-content {
				text-align: left;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: 35rem !important;
			}
		}
		@media (max-width : 767px){
			section.transform-your-business ul {
				left: 33%;
			}
			.transforms-section h3.pro-tit {
				font-size: 1.3rem !important;
			}
			.transforms-section h3.pro-tit br{
				display: none;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: 100% !important;
				margin-bottom: 4rem;
			}
			.lesstime-wrapper .competitive-edge img {
				margin: 0 auto 1.5rem !important;
			}
			.magic-content {
				text-align: center;
			}
			video {
				display: none;
			}
		}

		.page-id-14 .transforms-section .prog-bar-new,
		.page-id-11293 .transforms-section .prog-bar-new {
			margin: 5rem 0 !important;
		}		
		
		
		@media (max-width:1024px){
.col-lg-12.card-im.magic-down, .col-lg-12.card-im.magic-down-1, .col-lg-12.magic-zig, .col-lg-12.magic-zig {
				margin-top: 3rem !important;
			}
			button.in-but {    
				margin-left: 0rem; 
			}

			.col-lg-12.magic-zig::before, .col-lg-12.card-im::before{
				display:none !important;
			}			

			.para-magic {
				color: #000;
				text-align: left;
				margin-top: 2rem;
			}

			.row.mag-row {
				display: flex;
				align-items: flex-start;
				flex-direction: column-reverse;
				justify-content: center;
			}

			.col-lg-12.magic-zig .row {
				display: flex;
				justify-content: center;
			}

			p.para-magic.par-ma-1 {
				text-align: left;
				margin-left: -10rem;
				margin-top: 4rem;
			}


		}
		@media (min-width:1024px) {

			.reedit-circle .outer_circle {
				border-radius: inherit;
				border: 0.35rem dotted #5a5a5a;
				width: 31rem;
				height: 30rem;
			}
			.reedit-circle .outer_circle:before {
				content: "";
				display: block;
				width: 72%;
				height: 2rem;
				border-left: 0.3rem solid #424242;
				border-right: 0.3rem solid #424242;
				background: #fff;
				position: relative;
				top: -2.5rem;
				margin: 0 auto;
			}
			.reedit-circle .inner_circle.inner-icon img {
				position: absolute;
				top: 5.5rem;
				left: 7.8rem;
				border: 0;
				border-radius: 33rem;
				padding: 0;
				background-color: #ffff;
				box-shadow: 0 0 2rem 1rem rgb(221 221 221 / 45%);
				width: 50%;
			}
			.reedit-circle .inner_circle.inner-icon img {
				top: 0;
				left: 3rem;
				width: 81%;
			}
			.reedit-circle  .outer_circle ul li {
				font-weight: 500;
			}
			.reedit-circle li.circle_1 {
				top: -3rem;
				right: -2.5rem;
			}
			.reedit-circle li.circle_2 {
				top: 11rem;
				left: inherit;
				right: -2.5rem;
			}
			.reedit-circle li.circle_3 {
				right: -2.5rem;
				bottom: -2rem;
			}
			.reedit-circle li.circle_4 {
				left: 13rem;
				bottom: -2rem;
			}
			.reedit-circle li.circle_5 {
				bottom: -2rem;
				right: inherit;
				left: -2.5rem;
			}
			.reedit-circle li.circle_6 {
				top: 11rem;
				right: inherit;
				left: -2.5rem;
			}
			.reedit-circle li.circle_7 {
				right: inherit;
				top: -3rem;
				left: -2.5rem;
			}
			.reedit-circle.howworks-circle .circle_story_6 p {
				width: 75%;
			}
			.reedit-circle ul.circle_story_item.list-inline li.__item img {
				width: 5.5rem;
				height: 5.5rem;
				margin-bottom: 1rem;
			}
			.reedit-circle li.__item.circle_story_1  {
				top: -12rem;
				right: 7.5rem;
			}
			.reedit-circle li.__item.circle_story_2  {
				top: 2rem;
				right: 5.5rem;
			}
			.reedit-circle li.__item.circle_story_3  {
				left: 82.5rem;
				bottom: 6.5rem;
			}
			.reedit-circle li.__item.circle_story_4  {
				bottom: 6.5rem;
				left: 16rem;
			}
			.reedit-circle li.__item.circle_story_5 {
				top: 19rem;
				left: 4.8rem !important;
			}
			.reedit-circle li.__item.circle_story_6 {
				top: 1rem;
				left: 2rem;
			}
			.reedit-circle li.__item.circle_story_7 {
				top: -13rem;
				left: 2rem;
			}
			.reedit-circle .outer_circle {
				background: transparent;
			}
		}
		@media (max-width: 767px){
			.we-love-section .image img {
				width: 100%;
				height: auto;
				object-fit: contain;
				margin: -4rem auto 0;
			}
			.we-love-section .heading h1 {
				text-align: center;
			}
			.transform-your-business .magic-art h5 {
				margin-top: 1rem;
			}
		}
		section.howworks-circle.reedit-circle, section.value-driven-sec, .na-entire-magic-pg section.accelerate-your-underwriting .analyst-section, .na-entire-magic-pg section.ready-section {
			background: #fff !important;
			padding-top: 3.3rem;
			padding-bottom: 3.3rem;
		}
		section.accelerate-underwriting-sec, section.want-to-learmore, .transforms-section, .block-section {
			background-color: #f5f5f5 !important;
			padding-top: 3.3rem;
			padding-bottom: 3.3rem;
		}
		.transform-your-business .magic-art h5 {
			font-size: 1.7rem;
			font-weight: 400;
			color:#AE7F2E;
			line-height: 1.2;
			margin-bottom: 1rem;
		}
		section.want-to-learmore .inner-more-cnt p a {
			font-weight: 500;
		}
		section.want-to-learmore .inner-more-cnt h4 {
			font-weight: 400;
		}
		.transforms-section .progress .progress-value span.in-val1 {
			z-index: 15;
			position: relative;
			margin-top: 1rem;
			font-size: 5rem;
			font-weight: 600;
/* 			background: linear-gradient(#F82774, #6427DB);
		-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
*/
			color: #21552F;
	
		}
		.transforms-section small {
			font-size: 58%;
			font-weight: 500;
		/*	background: linear-gradient(#F82774, #6427DB);
			background: -webkit-linear-gradient(#ba8942, #1d542e);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;*/
				color: #21552F;
		}
		/*-- spacing --*/
		.page-id-11245 section.value-driven-sec.transforms-section.docapi-platform {
			padding-top: 3.75rem !important;
			padding-bottom: 4rem !important;
		}
		.page-id-11245 .na-entire-magic-pg section.ready-section {
			padding: 0!important;
			padding-top: 3.3rem !important;
		}
		/*.page-id-11245 section.value-driven-sec.transforms-section{
		padding-top: 0 !important;
		}*/
		.page-id-11245 section.value-driven-sec.transforms-section{
			padding-top: 3.3rem !important;
		}
		.transform-your-business .magic-art:nth-child(5), .transform-your-business .magic-art:nth-child(6){
			min-height: 100%;
		}
		.heading p, section.want-to-learmore .inner-more-cnt .para-main p, .block-section .magic-content h4.font-normal {
			margin: 2.5rem auto 3.5rem !important;
		}
		section.want-to-learmore .inner-more-cnt h3, section .heading h2, .value-driven-sec .heading h2{
			margin-bottom: 0;
			padding-bottom: 0;
		}
		@media (max-width: 991px){
			.page-id-11245 section.value-driven-sec.transforms-section.docapi-platform img {
				margin-bottom: 3.5rem;
			}
		}
		@media (max-width: 767px){
			.heading p, section.want-to-learmore .inner-more-cnt .para-main p, .block-section .magic-content h4.font-normal {
				margin: 2.5rem auto 1.5rem !important;
			}
			.page-id-11245 .na-entire-magic-pg section.ready-section {
				padding-bottom: 3.5rem !important;
			}
			p.para-magic.par-ma-1 {
				text-align: left;
				margin-left: -12rem;
				margin-top: 5rem;
			}


		}
	</style>
	<!-- new color change ends -->

	<!-- spacing -->
	<?php
	global $post;
	if( $post->ID == 14) { ?>
	<style>
		section{
			padding: 3.5rem 0 4rem !important;
		}
		.page-id-14 .transforms-section .prog-bar-new{
			margin: 0 0 .75rem !important;
		}
		.transforms-section .heading p, .block-section .magic-content h4.font-normal {
			margin: 2.5rem auto !important;
		}
		section.transforms-section {
			padding-bottom: 3rem !important;
		}
		section.value-driven-sec {
			padding-bottom: 3.5rem !important;
		}
		.lesstime-wrapper .row.competitive-edge {
			margin-top: 2rem;
		}
		.lesstime-wrapper .row.competitive-edge .magic-art {
			height: 26.5rem;
		}
		.lesstime-wrapper .bottom-cnt p {
			margin: 3.5rem auto 0;
		}
		section.block-section.lesstime-wrapper.pg-14 {
			padding-bottom: 1.5rem !important;
		}
		.work-content h2 {
			margin-bottom: 1.5rem;
		}
		.analyst-section .heading h2 {
			
		}
		section.want-to-learmore .card-learn-more {
			margin-top: 0;
		}
		section.lesstime-wrapper .inner-image img{
	    margin-bottom: 2rem;
	    }
		.section.accelerate-underwriting-sec h3, section.want-to-learmore .inner-more-cnt h3, section.accelerate-underwriting-sec h3{
			font-family:'Arial-bold';
		}
		@media (max-width: 991px){
			.page-id-14 .transforms-section .prog-bar-new {
				margin: 0 !important;
			}
			section.block-section.lesstime-wrapper.pg-14 {
				padding-top: 3.3rem !important;
			}
			.lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: 30rem !important;
			}
			.analyst-section .slider-item {
				min-height: 35rem;
			}
		}
		@media (max-width: 767px){
			
			.lesstime-wrapper .row.competitive-edge .magic-art {
				min-height: 100% !important;
				margin-bottom: 1.5rem;
			}
			.lesstime-wrapper .row.competitive-edge {
				margin-top: 0;
			}
			.lesstime-wrapper .bottom-cnt p {
				margin: 0 auto;
			}
			section.howworks-circle.reedit-circle {
				padding-bottom: 0 !important;
			}
		}
	</style>
	<?php } ?>
	<style>
		.header-marquee label.hs-form-booleancheckbox-display {
			font-size: 1.25rem;
		}
		.header-marquee ul.inputs-list{
			padding-left: 0;
		}
		.header-marquee .input ul.inputs-list li.hs-form-booleancheckbox{
			text-align: left;
		}
		.header-marquee .hbspt-form .hs-form>div .input input, textarea {
			font-size: 1.25rem !important;
			border: 0;
			border-bottom: .15rem solid #cad5e2;
			background: transparent;
		}
		.header-marquee input.hs-button.primary.large {
			background-image: none;
			padding: 1rem 1.5rem;
			font-size: 1.25rem !important;
			background: #4924AB !important;
			border-color: #4924AB !important;
			font-weight: 600;
			width: 35%;
			margin-top: 1rem;
		}
		.header-marquee input.hs-button.primary.large:hover, input.hs-button.primary.large:focus {
			background-image: none;
			border: 0 !important;
			background: #f82774 !important;
			border-color: #f82774 !important;
			color: #fff !important;
		}
		.header-marquee .input ul.inputs-list li.hs-form-booleancheckbox input#t_c-ba70523a-52f7-49bb-87cd-18bb067dfdf8 {
			width: 9% !important;
			height: 1.05rem !important;
			margin-bottom: 0;
			margin-top: 1rem;
		}
		.header-marquee .hs-richtext.hs-main-font-element p {
			font-size: 2.3rem !important;
			color: #f82774 !important;
			line-height: 1.25;
			margin-bottom: 0;
		}
		.header-marquee .hs-richtext.hs-main-font-element p strong{
			font-weight: 400 !important;
		}
		.header-marquee label.hs-error-msg.hs-main-font-element, label.hs-main-font-element {
			font-weight: 400;
			color: #f2545b;
			font-size: 1.25rem;
			margin-bottom: 0;
		}
		.header-marquee label.hs-form-booleancheckbox-display span, label.hs-form-booleancheckbox-display span a {
			font-weight: 400;
			font-size: 1.05rem;
		}
		.header-marquee .custom-modal-content .hbspt-form {
			padding-left: 7%;
			padding-right: 7%;
		}
		.header-marquee ul.no-list.hs-error-msgs.inputs-list {
			margin-bottom: 0;
		}
		.header-marquee .hs-fieldtype-text.field.hs-form-field {
			min-height: 100%;
			max-height: 100%;
		}
		
		header#header .logo-sec {
			margin-left: 0.3rem !important;
		}	
		header .navigation-item .menu-items {
			justify-content: flex-end !important;
			align-items: baseline;
			display: flex;
		}
		header .navigation-item .menu-items ul#menu {
			padding-left: 2rem !important;
			margin-right: -1.3rem;
		}
		.faq-answer p {
			font-size: 1.45rem !important;
		}
	</style>
	<script>
		/*------------------------------*/
		// Select all number elements
		const numberElements = document.querySelectorAll('.in-val1');

		// Create an Intersection Observer for each number
		numberElements.forEach((element) => {
			const observer = new IntersectionObserver(entries => {
				entries.forEach(entry => {
					if (entry.isIntersecting) {
						animateNumber(element);
						observer.unobserve(element);
					}
				});
			});

			// Observe the current number element
			observer.observe(element);
		});

		// Function to animate a number
		function animateNumber(element) {
			const target = +element.getAttribute('data-target');
			let current = 0;
			const increment = target / 100; // Adjust for the desired animation speed

			const animation = setInterval(() => {
				current += increment;
				element.textContent = Math.floor(current);

				if (current >= target) {
					element.textContent = target;
					clearInterval(animation);
				}
			}, 20); // Adjust the interval for smoother or faster animation
		}

	</script>


