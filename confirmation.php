<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Luminuteems | Request accepted!</title>
        <meta property="og:title" content="Luminuteems | Request accepted!" />
        <meta property="og:image" content="brand.svg"/>
        
        <meta property="og:description" content="Luminuteems | Request accepted!">
        <meta name="description" content="Luminuteems | Request accepted!">
        <meta name="twitter:title" content="Luminuteems | Request accepted!">
        <meta name="twitter:image:src" content="brand.svg"/>
        <link rel="stylesheet" href="folder/style-folder/bootstrap.css">
        <link rel="stylesheet" href="folder/style-folder/bootstrap-icons.css">

        <script src="folder/bootstrap.js"></script>
        

        <link rel="shortcut icon" href="brand.svg" type="image/x-icon">
        <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet">


        
    </head>

    <body>
        
        <header class="header214">
            <div class="container header__container214">
                <nav class="header__nav214">
                    <a class="logo214 header__logo214" href="./">
                        <img class="logo-img214 d-inline-block align-text-center" src="brand.svg" alt="" />
                        Luminuteems
                    </a>
        
                    <button 
                        class="menu-btn214" aria-expanded="false" 
                        aria-controls="menu-container" 
                        type="button"
                        data-menu-button>
                        <svg class="menu-svg214" aria-label="" width="40" height="40">
                            <use class="menu-btn__icon-open" href="folder/style-folder/sprite.svg#open-menu-icon">
                            </use>
                        </svg>
                    </button>
        
                    <div class="backdrop214 is-hidden" data-backdrop></div>
                        <div class="menu-container214" id="menu-container" data-menu>
                            <button class="menu__close-btn214" type="button" data-menu-close>
                                <svg aria-label="" width="30" height="30">
                                    <use class="menu__icon-close214" href="folder/style-folder/sprite.svg#modal-close">
                                    </use>
                                </svg>
                            </button>
                            <ul class="header__list214">
                                <li class="header__item214">
                                    <a class="header__link214 active214"
                                        href="./#home">Home</a>
                                </li>
                                <li class="header__item214">
                                    <a class="header__link214" href="./#about">About us</a>
                                </li>
                                 
                                <li class="header__item214">
                                    <a class="header__link214" href="./#workers">Our People</a>
                                </li>
                                

                                
                                <li class="header__item214">
                                    <a class="header__link214" href="./#contact-footer">Contacts</a>
                                </li>
                                
                            </ul>
                        </div>
                    
                </nav>
            </div>
        </header>
        


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-returns__sliderst{
		margin: 0px;
		padding: 0px;
		font-family: 'Roboto Condensed', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 339px 0px;
	}
	.bodyClass1-returns__sliderst{
		background: #faf3e0;
		color: #ffffff;
	}
	.bodyClass2-returns__sliderst{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-returns__sliderst{
		background: #fff;
		color: #111;
	}
	.wrapage-block-returns__sliderst{
		background-size: 100%;
		width: 100%;
	}
	.box_main-returns__sliderst{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-returns__sliderst h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-returns__sliderst p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-returns__sliderst{
		text-align: start;
	}
	.mainBlock-returns__sliderst ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-returns__sliderst ul>li span{
		font-weight: bold;
	}
	.mainBlock-returns__sliderst{
		max-width: 858px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-returns__sliderst .cBlock-returns__sliderst{
		text-align: start;
	}

	.bodyClass3-returns__sliderst .mainBlock-returns__sliderst{
		background: none;
		border-top: 2px dotted #f3f4ed;
		border-bottom: 2px dotted #f3f4ed;
	}
	.bodyClass2-returns__sliderst .mainBlock-returns__sliderst{
		background: #222831;
		color: #fff !important;
		box-shadow: 0px 0px 20px #222831;
	}
	.bodyClass2-returns__sliderst .mainBlock-returns__sliderst p{
		color: #fff !important;
	}
	.bodyClass1-returns__sliderst .mainBlock-returns__sliderst{
		background: #044E55;
		color: #ffffff;
		border-left: 1px solid #310B0B;
	}
	.bodyClass1-returns__sliderst .mainBlock-returns__sliderst p{
		color: #ffffff !important;
	}
	.order-returns__sliderst{
		font-size: 21px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-returns__sliderst p{
			padding: 0px 15px;
		  }
		  .box_main-returns__sliderst h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-returns__sliderst{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-returns__sliderst{
			height: 100%;
		}
	}
</style>
<div class="bodyClass1-returns__sliderst" id="mainWrapp-returns__sliderst">


	<div class="wrapage-block-returns__sliderst">
		<div class="box_main-returns__sliderst">
			<div class="mainBlock-returns__sliderst">
				<p>We're truly grateful for your outreach and the confidence you've placed in us. Your support empowers our dedicated team to enhance the caliber of our offerings continually.</p>
<p>Remember, your insights, feedback, and suggestions are invaluable to our growth and evolution. If there's anything on your mind or if you require assistance, please feel free to reach out. Our commitment is to be readily available to assist you.</p>
<p class="cBlock-returns__sliderst">With heartfelt thanks and warm wishes!</p>
			</div>
		</div>
	</div>


</div>



        <section class="footer section-scroll" id="contact-footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="row row-cols-lg-3 footer-row214 flex-row justify-content-lg-around">

                        <div class="col-12 col-lg-4 mb-4">
                            <div class="footer__content214">
                                <div class="logo-box">
                                    <a class="logo214 footer-logo-link justify-content-md-start" href="./">
                                        <img class="logo-img214 d-inline-block align-text-center" src="brand.svg" alt=""/>
                                        Luminuteems
                                    </a>
                                </div>
                                <div class="footer__text214 text-md-start">Our values and operating principles guide our approach to achieving the goals and objectives we set for ourselves, striving to meet and exceed the expectations of our clients. We are focused on providing high-quality services that can help our clients reach new heights.</div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-4 mb-4 footer-box-menu">
                            <div class="footer__content214">
                                <h5 class="footer__title214 text-md-start">Menu</h5>
                                <ul class="footer__list214 align-items-md-start">
                                    <li class="footer__menu-item214"> 
                                        <a href="./#home">Home</a>
                                    </li>
                                    <li class="footer__menu-item214">
                                        <a href="./#about">About us</a>
                                    </li>
                                     
                                    <li class="footer__menu-item214">
                                        <a href="./#workers">Our People</a>
                                    </li>
                                    
                                    
                                    <li class="footer__menu-item214">
                                        <a href="./#comments">Comments</a>
                                    </li>
                                    
                                
                                    <li class="footer__menu-item214">
                                        <a href="./#contact-footer">Contacts</a>
                                    </li>
                                
                                </ul>
                            </div>
                        </div>
        
                        
                        <div class="col-12 col-lg-4 mb-4">
                            <div class="footer__content214">
                                <h5 class="footer__title214 footer__adres-title214 text-md-start">Contacts</h5>
                                <ul class="footer__list214  footer__adres-list214 align-items-md-start">
                                    <li class="footer__adres-item214  text-md-start">
                                        <h6 class="footer-contact-us-title">Address Location</h6>
                                        <div> 11415, Wentworth Court, 22407, Fredericksburg, United States</div>
                                    </li>
                                    <li class="footer__adres-item214 text-md-start">
                                        <h6 class="footer-contact-us-title">Mailing address</h6>
                                        <a href="mailto:manager.luminuteems@gmail.com">manager.luminuteems@gmail.com</a>
                                    </li>
                                    <li class="footer__adres-item214 text-md-start">
                                        <h6 class="footer-contact-us-title">Telephone number</h6>
                                        <a href="tel:+1 077 753 227">+1 077 753 227</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="row footer__politik214 flex-row">
                    <div class="col-12 col-md-4 footer__politik-item214">
                        <a class="footer__politik-link214" href="Privacy.html">Privacy policy</a>
                    </div>
                    <div class="col-12 col-md-4 footer__politik-item214">
                        <a class="footer__politik-link214" href="terms.html">Terms & Conditions</a>
                    </div>
                    <div class="col-12 col-md-4 footer__politik-item214">
                        <a class="footer__politik-link214" href="legal-disclaimer.html">Disclaimer</a>
                    </div>
                </div>
            </div>
        </section>



        <style>
            :root {

                --accent-color: #0b4dea;
                --bg-accent-color: #b8cbfa;
                --bg-gray: #f2f2f2;
                --footer-bg-color: #1d1d1d;
                --hover: #bdb7b7;
                --white: #fff;
                --black: #000000;
                --transition: all 300ms linear;
                --margin20: 20px;
                --margin30: 29px;
                --margin40-50: 40px;
            }

            *, *::before, *::after {
                margin: 0;
                padding: 0;
                border: none;
                box-sizing: border-box;
            }
            html, body {
                height: 100%;
                min-width: 320px;
            }
            body {
                font-family: 'Barlow Condensed', sans-serif !important;
                line-height: 1.5;
                background-color: #ffffff;
                color: #010101;
                overflow-x: hidden;
            } 
            img {
                display: block;
                max-width: 100%;
                height: auto;
            }
            .section {
                padding: 50px 0;
            }
            @media (min-width: 768px) {
                .section {
                    padding: 68px 0;
                }
            }
            h1 {
                font-family: 'Viaoda Libre', sans-serif;
                font-size: 1.55rem;
                font-weight: 700;
                line-height: 1.2;
                text-transform: initial;
            }
            h2, h3, h4, h5 {
                font-family: 'Viaoda Libre', sans-serif;
                font-weight: 500;
                text-transform: inherit
            }
            
            h2 {
                font-size: 1.8rem;
                margin-bottom: var(--margin30);
                text-align: center;
            }
            @media (min-width: 576px) {
                h1 {
                    font-size: 2rem;
                }
                h2 {
                    font-size: 2.25rem;
                }  
            }
            h3 {
                font-size: 1.25rem;
            }
            a {
                text-decoration: none;
                color: inherit;
                transition: var(--transition);
            }
            a:hover,
            a:focus {
                color: var(--hover)
            }


            .header214 {
                position: relative;
                border-bottom: 1px solid #ececec;
            }

            .logo214 {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                font-size: 1rem;
                color: var(--black);
                flex-wrap: wrap;
                margin-right: 0;
            }
            .logo214:hover {
                color: var(--accent-color);
            }
            
            .logo-img214 {
                height: 45px;
                margin-right: 4px;
            }

            @media (min-width: 480px) {
                .logo214 {
                    font-size: 1.15rem;
                }
                .logo-img214 {
                    height: 62px;
                }
            }
            @media (max-width: 767px) {
                .header__logo214 {
                    padding-top: 16px;
                    padding-bottom: 16px;
                }     
            }
            @media (min-width: 768px) {
                .header__logo214 {
                    margin-right: 88px;
                }     
            }
           @media (min-width: 1200px) {
                .header__logo214 {
                    margin-right: 93px;
                }
            }
            

            .header__nav214 {
                display: flex;
                align-items: center;
                justify-content: space-between; 
            }

            .menu-btn214 {
                display: inline-block;
                width: 40px;
                height: 40px;
                margin: 0;
                padding: 0;

                border: none;
                fill: var(--black);
                background-color: transparent;

                transition: var(--transition);
            }
            .menu-btn214:hover,
            .menu-btn214:focus {
                fill: var(--accent-color);
            }

            @media (min-width: 768px) {
                .menu-btn214 {
                    display: none;
                }
            }

            .backdrop214 {
                position: fixed;
                top: 0;
                left: 50%;
                transform: translateX(-50%);

                width: 100vw;
                height: 100vh;
                background-color: rgba(0, 0, 0, 0.2);

                opacity: 1;
                visibility: visible;
                pointer-events: initial;
                overflow-y: scroll;
                transition: var(--transition);  
            }
            .backdrop214.is-hidden {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }

            @media (max-width: 500px) {
                .menu-container214 {
                    max-width: 320px;
                }
            }
            
            @media (max-width: 767px) {
                .menu-container214 {
                    position: fixed;
                    top: 0;
                    right: 0;
                    display: none;
                    
                    height: 100vh;
                    padding: var(--margin20);
                    width: 320px;
                    background-color: 
                    var(--black);
                }
               .menu-container214.is-open {
                    display: flex; 
                    flex-direction: column; 
                    z-index: 5;
                }  
            }       
            @media (min-width: 768px) {
                .menu-container214 {
                    display: flex;
                    align-items: center; 
                }   
            }
            .menu__close-btn214 {
                margin-right: auto;
                background-color: transparent;
                transition: var(--transition);
            }
            @media (min-width: 768px) {
                .menu__close-btn214 {
                    display: none;
                }
            }
            .menu__icon-close214 {
                fill: var(--white);
                transition: var(--transition);
            }
            .menu__icon-close214:hover {
                fill: var(--accent-color);
            }


            .header__list214 {
                list-style: none;
                padding: 6px;
                margin-top: var(--margin20);
                margin-bottom: 0;
            }
            @media (min-width: 768px) {
                .header__list214 {
                    display: flex;
                    padding: 0;
                    margin-top: 0; 
                }
            }
            .header__item214 {
                text-align: start;
            }
            @media (max-width: 767px) {
                .header__item214:not(:last-child) {
                    margin-bottom: 20px;
                }
            }
            @media (min-width: 768px) {
                .header__item214 {
                    text-align: start; 
                }   
            }

            .header__link214 {
                display: block;

                font-weight: 500;
                font-size: 1.1rem;
                line-height: 1.17;
                color: var(--white);

                transition: var(--transition);
            }
            
            @media (min-width: 768px) {
                .header__link214 {
                    position: relative;
                    padding: 29px 9px;
                    font-size: 14px;
                    line-height: 1.14;
                    color: var(--black);
                }
            }

            .active214 {
                font-weight: 700;  
            }
            
            .active214:after {
                position: absolute;
                left: 0;
                bottom: -1px;

                content: "";
                display: block;

                width: 100%;
                height: 4px;
                border-radius: 2px;
                background-color: var(--accent-color);
            }

            .hero214 {
                background-image: linear-gradient(rgb(255 255 255 / 0%), rgb(0 0 0 / 57%), rgb(0 0 0 / 93%)), url(uploads/background-1600x9000.jpg);
               
                background-repeat: no-repeat;
                background-size: cover;
                background-position: center;
            }
            
            .hero__box214 {
                position: relative;
                text-align: center;
            }
            .hero__title214 {
                padding: 80px 0 160px 0;
                margin-bottom: 0;
                color: var(--white);
            }
            @media (min-width: 768px) {
                .hero__title214 {
                    padding: 220px 0 260px 0;
                    margin-top: 0;
                }
            }

            .phone-btn-box214 {
                width: 80%;
                position: absolute;
                bottom: 40px;
                left: 50%;
                transform: translateX(-50%);
            }
            @media (min-width: 480px) {
                .phone-btn-box214 {
                    width: 55%;
                }
            }
            @media (min-width: 768px) {
                .phone-btn-box214 {
                    width: fit-content;
                    bottom: 115px;
                }
            }
            .phone-btn-box214 a {
                width: 100%;
                font-size: 18px;
            }
            

            .about {
                background-color: var(--accent-color);
            }
            .about-row214 {
                flex-direction: column;
                row-gap: 50px;
                color: var(--white)
            }
            .about-content214 {
                flex: 1; 
                text-align: center;
            }
            
            @media (min-width: 768px) { 
                .about-content214 {
                    padding: 0 20px;
                }
            } 

            .how-work214 {
                display: flex;
                flex: 1; 
                align-items: center;
                padding: 0 20px;
            }
            @media (min-width: 768px) {
                .about-row214.flex-md-row .how-work214 {
                    border-left: 2px solid white;
                }
                .about-row214.flex-md-row-reverse .how-work214 {
                    border-right: 2px solid white;
                }
                .about-row214.flex-md-column .how-work214{
                    margin-top: 29px;
                }  
            }
            
            .how-work__list214 {
                padding-left: 0;
                margin-bottom: 0;
                flex-direction: column;
                gap: 40px;
            }
            @media (min-width: 768px) {
                .about-row214.flex-md-column .how-work__list214 {
                    flex-direction: row; 
                }
            }
            .how-work__item214 {
                flex-wrap: wrap;
                flex-direction: column;
                align-items: center;
                gap: 11px;
                transition: var(--transition);
                color: var(--hover);
            }
            .how-work__item214:hover {
                color: var(--white);
            }
           
            @media (min-width: 768px) {
                .how-work__item214 {
                    color: var(--white);
                    gap: 11px;
                }
                .how-work__item214:hover {
                    color: var(--hover);
                }

                .about-row214.flex-md-row-reverse .how-work__item214 {
                    flex-direction: row;
                } 
                .about-row214.flex-md-row .how-work__item214 {
                    flex-direction: row;
                }

                .about-row214.flex-md-column .how-work__item214 {
                    flex-direction: column;
                    flex: 1;
                }
            }
           
            .how-work__svg214 {
                width: 40px;
                height: 40px;
                fill: var(--white);
                transition: var(--transition);
            }
            .how-work__item214:hover .how-work__svg214 {
                fill: var(--hover);
            }
            .how-work__text214 {
                text-align: center;
            }
            @media (min-width: 768px) {
                .how-work__text214 {
                    text-align: left;
                }
                .about-row214.flex-md-column  .how-work__text214{
                   text-align: center;
                }
            }

            .features214 {
                background-image: url(folder/style-folder/black-bg.png), linear-gradient(rgb(44 44 44 / 46%), rgb(0 0 0 / 47%)), url(uploads/background-1600x9001.jpg);
               
                background-repeat: no-repeat;
                background-size: cover;
                background-position: center;
                color: var(--white);
            }
            @media (min-width: 768px) {
                .features214 {
                     padding: 100px 0;
                }
            }
            .features__titel214 {
                text-align: center;
                margin-bottom:50px;
            }
            .features__list214 {
                flex-direction: column;
                padding-left: 0;
                gap: 39px;
            }
            @media (min-width: 768px) {
                .features__list214.flex-md-column {
                    width: 60%;
                    margin: 0 auto;
                }
            }
            .features-item214 {
                gap: 10px;
                margin-bottom: var(--margin40);
                flex-direction: column !important;
                align-items: center;
                
            }

            @media (min-width: 768px) {
                .features-item214 {
                    gap: 11px;
                }
                .features__list214.flex-md-row  .features-item214 {
                    flex: 1;
                    flex-direction: column;
                    align-items: center;
                }
                .features__list214.flex-md-row  .features-desc214 {
                    text-align: center;
                }
            }
            .features-icon214 {
                background-color: var( --accent-color);
                border-radius: 50%;
            }
            .features-icon214 svg {
                height: 45px;
                width: 45px;
                fill: var(--white);
                transition: var(--transition);
            }
            .features-item214:hover .features-icon214 svg {
                fill: var(--hover);
            }

            .content-title214 {
                margin-bottom: 50px;
              
            }
            .content-pic214 {
                display: flex;
                align-items: center;
                justify-content: center;
            }
             @media (min-width: 768px) {
                .content-pic214 {
                    width: 80%;
                    margin: 0 auto;
                }
            }
            .content-pic214 img {
                height: 310px;
                object-fit: contain;
            }
            @media (max-width: 576px) {
                .content-pic214 img {
                    height: auto;
                }
            }
            .price-btn-box214 {
                flex-direction: column;
                margin-top: 19px;
            }
            @media (min-width: 768px) {
                .content214.flex-column ~ .price-btn-box214 {
                    flex-direction: row;
                }
            }
            .price-btn-box214 .price {
                margin: 0 19px;
            }
            .price {
                padding: 20px 0;
                text-align: center;
            }
            .content__phone-button214 {
                margin-top: 19px;
            }


            .workers214 {
                background-color: var(--accent-color);
                color: var(--white);
            }
            @media (min-width: 768px) {
                .workers214 {
                    padding-top: 60px;
                }
            }
            
            .workers-title214 {
                margin-bottom:  39px;
            }
            @media (min-width: 768px) {
                .workers__list214 {
                    flex-direction: row;
                }
            }
            .worker__item2 {
                padding-bottom: 50px;
            }
            @media (min-width: 768px) {
                .worker__item2 {
                    position: relative;
                    transition: var(--transition);
                    overflow: hidden;
                }
                .worker__item2 {
                    padding: 11px;
                }
                .worker__item1 {
                    padding: 0;
                    margin: -0.7px 0 0 -0.8px;
                }  
            }
            
            .workers__avatar214 {
                transition: var(--transition);
                overflow: hidden;
                border-radius: 4%;
                width: 70%;
                margin: 0 auto;
                filter: grayscale(0.8);
            }

            @media (min-width: 768px) {
                .workers__avatar214 {
                    width: 100%;
                }
                .worker__item2 .workers__avatar214 {
                    border-radius: 20%;
                }
                .worker__item1 .workers__avatar214 {
                    border-radius: 0;
                }
                .worker__item2:hover .workers__avatar214 {
                    filter: brightness(0.5);
                }
            }
            
            .workers__avatar214 img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .workers__data214 {
                width: 100%;
                margin-top: 29px;

                display: flex;
                flex-direction: column;
                justify-content: center;
                text-align: center;
            }

            @media (min-width: 768px) {
                .workers__data214 {
                    position: absolute;
                    left: 0;
                    bottom: 0;
                    padding: 11px 10px;
                    transform: translateY(30%);

                    background-color: transparent;
                    color: transparent;
                }
                .worker__item2  .workers__data214 {
                    padding: 11px;
                }
                .worker__item1  .workers__data214 {
                    padding: 11px 10px;
                }
                

                @keyframes anim-text {
                    0% {
                        transform: translateY(30%);
                        color: transparent;
                    }
                    30% {
                        color: transparent;
                    }
                    100% {
                        transform: translateY(-20%);
                        color: #ffff;
                    }
                }
                .worker__item2:hover .workers__data214 {
                    animation-name: anim-text;
                    animation-duration: 500ms;
                    animation-fill-mode: both;
                    animation-direction: alternate;
                    transition-timing-function:  ease;
                }
            }
            
            .workers-name214 {
                    font-size: 1.55rem;
                    margin-bottom: 10px;
                }
                .workers-position214 {
                    margin-bottom: 0;
                    font-size: 1.15rem;
                }

            @media (min-width: 768px) {
                .workers-name214 {
                    font-size: 1.15rem;
                    margin-bottom: 3px;
                }
                .workers-position214 {
                    margin-bottom: 0;
                    font-size: 1rem;
                }  
            }

            .comments {
                position: relative;
            }
            .comments__col214 {
                display: flex;
                flex-direction: column;
            }
            .comment__content214 {
                padding: 10px 11px;
            }
            .comments__titel214 {
                margin: 39px 0 39px;
            }
            @media (min-width: 768px) {
                .comments__titel214 {
                    margin: 19px 0 39px;
                }
            }
            .comments-avatars {
                overflow: hidden;
                position: relative;
                width: 75%;
                margin: 0 auto;
            }
            @media (min-width: 768px) {
                .comments-avatars {
                    width: 100%;
                }
            }
            
            .comments__avatar214 {
                height: 500px;
                filter: grayscale(0.8);
            }
            @media (min-width: 768px) {
                .comments__avatar214 {
                    width: 100%;
                }
            }
            
            .comments__avatar214 img {
                overflow: hidden;
                height: 100%;
                width: 100%;
                object-fit: cover;
            }
            #reviewer-2 {
                position: absolute;
                overflow: hidden;
                top:0;
                left: 0;
                transform: translateX(20%);
                opacity: 0;
                transition: var(--transition)
            }
            .comments__content214 {
                padding: 11px 0;
            }
            @media (min-width: 768px) {
                .comments__content214 {
                    padding: 11px 39px;
                }
            }

            #for-reviewer-2 {
                    padding-top: 50px;
                }
            @media (min-width: 768px) {
                #for-reviewer-2 {
                    padding-top: 29px;
                }
            }

            .decor-sq {
                position: absolute;
                left: 0;
                width: 40%;
                height: 140px;
                z-index: -1;

                background-color: var(--accent-color);
            }
            @media (max-width: 767px) {
                .decor-sq {
                    top: 66%;
                }
            }
            @media (min-width: 768px) and (max-width: 991px) {
                .decor-sq {
                    height: 234px;
                    top: 47%;
                    width: 70%;
                }
            }
            @media (min-width: 992px) {
                .decor-sq {
                    left: 0;
                    bottom: 45px;
                    width: 50%;
                }
            }

            .blog214 {
                padding: 70px 0;
                background-image: linear-gradient(rgb(194 194 194 / 47%), rgb(0 0 0 / 57%), rgb(0 0 0 / 93%)), url(uploads/background-1600x9002.jpg);
                background-attachment: fixed;

                color: var(--white);
            }
            .blog__titel214 {
                margin-bottom: var(--margin40-50);
            }
            .blog214 .accordion-item {
                border-top-width: 0;
                border: none;
                background-color: transparent;
            }

            @media (min-width: 768px) {
               .accordion {
                    width: 70%;
                    margin: 0 auto;
               }
            }
            
            .accordion-item:not(:last-child) {
                margin-bottom:39px;
            }
            .accordion-button {
                padding: 19px 20px;
                font-style: normal;
                font-weight: 500;
                color: var(--black);
                background-color: #ffffffdb;
                border: none;

                border-radius: 20px;
                
                transition: var(--transition);
            }
            .accordion-item:first-of-type .accordion-button {
                border-radius: 20px;
            }
            .accordion-item:last-of-type .accordion-button.collapsed {
                border-radius: 20px;
            }

           .accordion-button::after {
                background-image: none!important;
            }
            .accordion-button:not(.collapsed)::after {
                background-image: none!important;
            }
            .accordion-button:not(.collapsed) {
                color: var(--black);
                background-color: #ffffffdb;
                box-shadow: none;
                transition: var(--transition);
            }
            .accordion-button:not(.collapsed):hover {
                background-color: #dfdfdfd6;
            }

            .accordion-button:hover {
                color: var(--black);
                background-color: #dfdfdfd6;
                box-shadow: rgba(0, 0, 0, 0.07) 0px 1px 1px, rgba(0, 0, 0, 0.07) 0px 2px 2px, rgba(0, 0, 0, 0.07) 0px 4px 4px, rgba(0, 0, 0, 0.07) 0px 8px 8px, rgba(0, 0, 0, 0.07) 0px 16px 16px;

                z-index: 1;
            }
            .accordion-button:focus {
               box-shadow: none;  
               border: none;
               z-index: 1;
            }
            .accordion-body {
                padding: 29px 29px 20px;
                color: var(--white);
            }


            .partners {
               background-color: #e6e3e3;
            }
            .partners__titel214 {
                margin-bottom: 50px;
                font-size: 1.55rem;
            }
            .partners .row {
                flex-direction: column;
            }
            @media (min-width: 576px) {
                .partners .row {
                    flex-direction: row;
                }
            }
            
            .partners__pic214 {
                padding: 19px;
                width: 60%;
                margin: 0 auto;
            }
            .partners__pic214 img {
                width: 100%;
            }
            @media (min-width: 576px) {
                .partners__pic214 {
                    width: 100%;
                }
            }
            @media (min-width: 768px) {
                  .partners__pic214 {
                    padding: 0 15px;
                }
            }
            @media (min-width: 992px) {
                  .partners__pic214 {
                    padding: 19px 18px;
                }
            }
            .politic-pading {
                padding: 40px 0; 
                overflow-x: hidden;
            }
            .section-form214 {
                background-color: var(--accent-color);
                color: var(--white);
            }
            .section-form__col214 {
                padding: 0 19px;
            }
            .section-form__text214 {
                flex-direction: column;
                align-items: center;
                margin-bottom: 44px;
            }
            .section-form__titel214 {
                margin-bottom: var(--margin30);
                
            }
            .section-form__desc214 {
                text-align: center;
                margin-bottom: 29px;
            }
            @media screen and (min-width: 992px) {
                .section-form__desc214 {
                    width: 80%;
                }
            }
            .section-form__pic214 {
                width: 230px;
                height: 230px;
                border-radius: 50%;
                filter: grayscale(0.8);
                overflow: hidden;
            }
            @media (min-width: 992px) {
                .section-form__col214.col-lg-6 .section-form__pic214 {
                    width: 180px;
                    height: 180px;
                    border-radius: 20px;
                }
            }

            .section-form__pic214 img {
                height: 100%;
                object-fit: cover;
            }

            @media (min-width: 992px) {
                .section-form__col214.col-lg-12 .form214 {
                    margin: 0 auto;
                    width: 62%;
                }
            }
            
            .form214 label {
                color: var(--white);
            }
            .form214 .input-main--componentcomponent,
            .form214 .textarea-main--componentcomponent {
                width: 100%;
                padding: 11px;
                margin-bottom: 11px;

                color: var(--white);
                background-color: transparent;
                border-bottom: 2px solid var(--white);
            }
            .form214 .input-main--componentcomponent::placeholder,
            .form214 .textarea-main--componentcomponent::placeholder {
                color: #ffffff99;
            }
            .form214 .textarea-main--componentcomponent {
                height: 6em;
                margin-bottom: 10px;
            }
            :focus-visible {
                outline: 0px;
            }
            
            .policy-agreement {
                margin-bottom: var(--margin30);
            }
            .policy-agreement .agreement-input {
                margin-right: 10px;
            }
            .policy-agreement .agreement-input:checked {
                accent-color: var(--hover);
            }
            .form .agreement-label {
                color: var(--grey);
            }
            .agreement-privacy-link {
                margin-left: 3px;
                color: inherit;
                font-weight: 600;
                transition: var(--transition);
            }
            .agreement-privacy-link:hover {
               color: var(--hover);  
            }
            .form214 .submit-btn-1 {
                width: 90%;
                font-size: 1rem;
            }

            @media (min-width: 500px) {
                .form214 .submit-btn-1 {
                    width: 60%;
                }
            }

            @media (min-width: 992px) {
                .section-form__col214.col-lg-12 .submit-btn-1 {
                    width: fit-content;
                    margin: 0 auto;
                }
            }

            .location214 {
                background-color: #d9d9d9; 
            }
            .location__map214 {
                width: 100%;
                height: 267px;
                border: 0; 
            }
            

            .footer {
                padding-top: 70px;
                padding-bottom: 0;
                background-color: var(--footer-bg-color);
                color: var(--white); 
            }
            .footer-grid {
                padding-bottom: 44px;
            }
            .footer__content214 {
                padding:  11px;
            }
            .footer-logo-link {
                justify-content: center;
                color: var(--white);
            }
            .footer__text214 {
                display: none;
                text-align: center;
                margin-top: 39px;
            }
            @media (min-width: 768px) {
                .footer__text214 {
                    display: block;
                }
            }
            @media (min-width: 992px) {
                .footer-box-menu {
                    padding-left: 39px;
                }
            }
            .footer__title214 {
                display: none;
                font-size: 18px;
                font-weight: 700;
                margin-bottom:  29px;
                text-align: center;
            }
            @media (min-width: 768px) {
                .footer__title214 {
                    display: block;
                }
            }

            .footer__list214  {
                padding: 0;
                margin: 0;
                list-style: none;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .footer__menu-item214 {
                margin-bottom: 10px;
            }

            .footer__adres-item214 {
                margin-bottom: 29px;
                text-align: center;
            }
          
            .footer__politik214 {
                display: flex;
                align-items: center;
                padding: 11px;
                font-size: 14px;
                border-top: 1px solid var(--white);
            }
            .footer__politik-item214{ 
                margin-bottom: 8px;
                text-align: center;
            }
            .footer__politik214.flex-column .footer__politik-item214 {
                text-align: center;
            }

            .footer__politik-link214 {
                color: var(--white)
                transition: var(--transition);
            }
            .footer__politik-link214k:hover {
                font-weight: 700;
                color: var(--hover);
            }
            .partners__link214 {
                cursor: auto;
            }
            
            .submit-btn-1 {
                appearance: none;
                background-color: #2ea44f;
                border: 1px solid rgba(27, 31, 35, .15);
                border-radius: 6px;
                box-shadow: rgba(27, 31, 35, .1) 0 1px 0;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-block;
                font-family: -apple-system, system-ui, "Segoe UI", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
                font-size: 14px;
                font-weight: 600;
                line-height: 20px;
                padding: 11px;
                position: relative;
                text-align: center;
                text-decoration: none;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: middle;
                white-space: nowrap;
            }

            .submit-btn-1:focus:not(:focus-visible):not(.focus-visible) {
                box-shadow: none;
                outline: none;
            }

            .submit-btn-1:hover {
                background-color: #2c974b;
            }

            .submit-btn-1:focus {
                box-shadow: rgba(46, 164, 79, .4) 0 0 0 3px;
                outline: none;
            }

            .submit-btn-1:disabled {
                background-color: #94d3a2;
                border-color: rgba(27, 31, 35, .1);
                color: rgba(255, 255, 255, .8);
                cursor: default;
            }

            .submit-btn-1:active {
                background-color: #298e46;
                box-shadow: rgba(20, 70, 32, .2) 0 1px 0 inset;
            }




            .submit-btn-2 {
                background-image: linear-gradient(#42A1EC, #0070C9);
                border: 1px solid #0077CC;
                border-radius: 4px;
                box-sizing: border-box;
                color: #FFFFFF;
                cursor: pointer;
                direction: ltr;
                display: block;
                font-family: "SF Pro Text", "SF Pro Icons", "AOS Icons", "Helvetica Neue", Helvetica, Arial, sans-serif;
                font-size: 16px;
                font-weight: 400;
                letter-spacing: -.022em;
                line-height: 1.47059;
                min-width: 30px;
                overflow: visible;
                padding: 8px 11px;
                text-align: center;
                vertical-align: baseline;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                white-space: nowrap;
            }

            .submit-btn-2:disabled {
                cursor: default;
                opacity: .3;
            }

            .submit-btn-2:hover {
                background-image: linear-gradient(#51A9EE, #147BCD);
                border-color: #1482D0;
                text-decoration: none;
            }

            .submit-btn-2:active {
                background-image: linear-gradient(#3D94D9, #0067B9);
                border-color: #006DBC;
                outline: none;
            }

            .submit-btn-2:focus {
                box-shadow: rgba(131, 192, 253, 0.5) 0 0 0 3px;
                outline: none;
            }



            .submit-btn-3 {
                background-color: #36A9AE;
                background-image: linear-gradient(#37ADB2, #329CA0);
                border: 1px solid #2A8387;
                border-radius: 4px;
                box-shadow: rgba(0, 0, 0, 0.12) 0 1px 1px;
                color: #FFFFFF;
                cursor: pointer;
                display: block;
                font-family: -apple-system, ".SFNSDisplay-Regular", "Helvetica Neue", Helvetica, Arial, sans-serif;
                font-size: 16px;
                line-height: 1.2;
                margin: 0;
                outline: 0;
                padding: 11px 10px 12px;
                text-align: center;
                transition: box-shadow .05s ease-in-out, opacity .05s ease-in-out;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                width: 100%;
            }

            .submit-btn-3:hover {
                box-shadow: rgba(255, 255, 255, 0.3) 0 0 2px inset, rgba(0, 0, 0, 0.4) 0 1px 2px;
                text-decoration: none;
                transition-duration: .15s, .15s;
            }

            .submit-btn-3:active {
                box-shadow: rgba(0, 0, 0, 0.15) 0 2px 4px inset, rgba(0, 0, 0, 0.4) 0 1px 1px;
            }

            .submit-btn-3:disabled {
                cursor: not-allowed;
                opacity: .6;
            }

            .submit-btn-3:disabled:active {
                pointer-events: none;
            }

            .submit-btn-3:disabled:hover {
                box-shadow: none;
            }



            .submit-btn-4 {
                align-items: center;
                background-image: linear-gradient(144deg, #AF40FF, #5B42F3 50%, #00DDEB);
                border: 0;
                border-radius: 8px;
                box-shadow: rgba(151, 65, 252, 0.2) 0 15px 30px -5px;
                box-sizing: border-box;
                color: #FFFFFF;
                display: flex;
                font-family: Phantomsans, sans-serif;
                font-size: 16px;
                justify-content: center;
                line-height: 1em;
                max-width: 100%;
                min-width: 140px;
                padding: 19px 24px;
                text-decoration: none;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                white-space: nowrap;
                cursor: pointer;
            }

            .submit-btn-4:active,
            .submit-btn-4:hover {
                outline: 0;
            }

            @media (min-width: 768px) {
                .submit-btn-4 {
                    font-size: 16px;
                    min-width: 196px;
                }
            }

            .submit-btn-5 {
                background-color: #111827;
                border: 1px solid transparent;
                border-radius: .75rem;
                box-sizing: border-box;
                color: #FFFFFF;
                cursor: pointer;
                flex: 0 0 auto;
                font-family: "Inter var", ui-sans-serif, system-ui, -apple-system, system-ui, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
                font-size: 1rem;
                font-weight: 500;
                line-height: 1.5rem;
                padding: .75rem 1.2rem;
                text-align: center;
                text-decoration: none #6B7280 solid;
                text-decoration-thickness: auto;
                transition-duration: .2s;
                transition-property: background-color, border-color, color, fill, stroke;
                transition-timing-function: cubic-bezier(.4, 0, 0.2, 1);
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                width: auto;
            }

            .submit-btn-5:hover {
                background-color: #374151;
            }

            .submit-btn-5:focus {
                box-shadow: none;
                outline: 2px solid transparent;
                outline-offset: 2px;
            }

            @media (min-width: 768px) {
                .submit-btn-5 {
                    padding: .75rem 1.5rem;
                }
            }




            .submit-btn-6 {
                align-items: center;
                background-clip: padding-box;
                background-color: #fa6400;
                border: 1px solid transparent;
                border-radius: .25rem;
                box-shadow: rgba(0, 0, 0, 0.02) 0 1px 3px 0;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-flex;
                font-family: system-ui, -apple-system, system-ui, "Helvetica Neue", Helvetica, Arial, sans-serif;
                font-size: 16px;
                font-weight: 600;
                justify-content: center;
                line-height: 1.25;
                margin: 0;
                min-height: 3rem;
                padding: calc(.875rem - 1px) calc(1.5rem - 1px);
                position: relative;
                text-decoration: none;
                transition: all 250ms;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: baseline;
                width: auto;
            }

            .submit-btn-6:hover,
            .submit-btn-6:focus {
                background-color: #fb8332;
                box-shadow: rgba(0, 0, 0, 0.1) 0 4px 12px;
            }

            .submit-btn-6:hover {
                transform: translateY(-1px);
            }

            .submit-btn-6:active {
                background-color: #c85000;
                box-shadow: rgba(0, 0, 0, .06) 0 2px 4px;
                transform: translateY(0);
            }



            .submit-btn-7 {
                background: #FF4742;
                border: 1px solid #FF4742;
                border-radius: 6px;
                box-shadow: rgba(0, 0, 0, 0.1) 1px 2px 4px;
                box-sizing: border-box;
                color: #FFFFFF;
                cursor: pointer;
                display: inline-block;
                font-family: nunito, roboto, proxima-nova, "proxima nova", sans-serif;
                font-size: 16px;
                font-weight: 800;
                line-height: 16px;
                min-height: 40px;
                outline: 0;
                padding: 12px 14px;
                text-align: center;
                text-rendering: geometricprecision;
                text-transform: none;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: middle;
            }

            .submit-btn-7:hover,
            .submit-btn-7:active {
                background-color: initial;
                background-position: 0 0;
                color: #FF4742;
            }

            .submit-btn-7:active {
                opacity: .5;
            }





            .submit-btn-8 {
                background-color: initial;
                background-image: linear-gradient(-180deg, #FF7E31, #E62C03);
                border-radius: 6px;
                box-shadow: rgba(0, 0, 0, 0.1) 0 2px 4px;
                color: #FFFFFF;
                cursor: pointer;
                display: inline-block;
                font-family: Inter, -apple-system, system-ui, Roboto, "Helvetica Neue", Arial, sans-serif;
                height: 40px;
                line-height: 40px;
                outline: 0;
                overflow: hidden;
                padding: 0 20px;
                pointer-events: auto;
                position: relative;
                text-align: center;
                touch-action: manipulation;
                user-select: none;
                -webkit-user-select: none;
                vertical-align: top;
                white-space: nowrap;
                width: 100%;
                z-index: 1;
                border: 0;
                transition: box-shadow .2s;
            }

            .submit-btn-8:hover {
                box-shadow: rgba(253, 76, 0, 0.5) 0 3px 8px;
            }








            .submit-btn-9 {
                align-items: center;
                appearance: none;
                background-clip: padding-box;
                background-color: initial;
                background-image: none;
                border-style: none;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-block;
                flex-direction: row;
                flex-shrink: 0;
                font-family: Eina01, sans-serif;
                font-size: 16px;
                font-weight: 800;
                justify-content: center;
                line-height: 24px;
                margin: 0;
                min-height: 64px;
                outline: none;
                overflow: visible;
                padding: 19px 26px;
                pointer-events: auto;
                position: relative;
                text-align: center;
                text-decoration: none;
                text-transform: none;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: middle;
                width: auto;
                word-break: keep-all;
                z-index: 0;
            }

            @media (min-width: 768px) {
                .submit-btn-9 {
                    padding: 19px 32px;
                }
            }

            .submit-btn-9:before,
            .submit-btn-9:after {
                border-radius: 80px;
            }

            .submit-btn-9:before {
                background-image: linear-gradient(92.83deg, #ff7426 0, #f93a13 100%);
                content: "";
                display: block;
                height: 100%;
                left: 0;
                overflow: hidden;
                position: absolute;
                top: 0;
                width: 100%;
                z-index: -2;
            }

            .submit-btn-9:after {
                background-color: initial;
                background-image: linear-gradient(#541a0f 0, #0c0d0d 100%);
                bottom: 4px;
                content: "";
                display: block;
                left: 4px;
                overflow: hidden;
                position: absolute;
                right: 4px;
                top: 4px;
                transition: all 100ms ease-out;
                z-index: -1;
            }

            .submit-btn-9:hover:not(:disabled):before {
                background: linear-gradient(92.83deg, rgb(255, 116, 38) 0%, rgb(249, 58, 19) 100%);
            }

            .submit-btn-9:hover:not(:disabled):after {
                bottom: 0;
                left: 0;
                right: 0;
                top: 0;
                transition-timing-function: ease-in;
                opacity: 0;
            }

            .submit-btn-9:active:not(:disabled) {
                color: #ccc;
            }

            .submit-btn-9:active:not(:disabled):before {
                background-image: linear-gradient(0deg, rgba(0, 0, 0, .2), rgba(0, 0, 0, .2)), linear-gradient(92.83deg, #ff7426 0, #f93a13 100%);
            }

            .submit-btn-9:active:not(:disabled):after {
                background-image: linear-gradient(#541a0f 0, #0c0d0d 100%);
                bottom: 4px;
                left: 4px;
                right: 4px;
                top: 4px;
            }

            .submit-btn-9:disabled {
                cursor: default;
                opacity: .24;
            }






            .submit-btn-10 {
                align-items: center;
                background-color: initial;
                background-image: linear-gradient(rgba(179, 132, 201, .84), rgba(57, 31, 91, .84) 50%);
                border-radius: 42px;
                border-width: 0;
                box-shadow: rgba(57, 31, 91, 0.24) 0 2px 2px, rgba(179, 132, 201, 0.4) 0 8px 12px;
                color: #FFFFFF;
                cursor: pointer;
                display: flex;
                font-family: Quicksand, sans-serif;
                font-size: 18px;
                font-weight: 700;
                justify-content: center;
                letter-spacing: .04em;
                line-height: 16px;
                margin: 0;
                padding: 18px 18px;
                text-align: center;
                text-decoration: none;
                text-shadow: rgba(255, 255, 255, 0.4) 0 0 4px, rgba(255, 255, 255, 0.2) 0 0 12px, rgba(57, 31, 91, 0.6) 1px 1px 4px, rgba(57, 31, 91, 0.32) 4px 4px 16px;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: baseline;
            }

            .submit-btn-10:hover {
                background-image: linear-gradient(#B384C9, #391F5B 50%);
            }

            @media (min-width: 768px) {
                .submit-btn-10 {
                    font-size: 21px;
                    padding: 18px 34px;
                }
            }
        </style>



        <script>
                const toggleMenuButton = document.querySelector('[data-menu-button]');
                const mobileMenu = document.querySelector('[data-menu]');
                const closeMenuButton = document.querySelector('[data-menu-close]');
                const menuBackdrop = document.querySelector("[data-backdrop]");

                function toggleMenu() {
                    const isExpanded = toggleMenuButton.getAttribute('aria-expanded') === 'true';
                    toggleMenuButton.classList.toggle('is-open');
                    toggleMenuButton.setAttribute('aria-expanded', !isExpanded);
                    mobileMenu.classList.toggle('is-open');
                    menuBackdrop.classList.toggle("is-hidden");
                    document.body.classList.toggle('no-scroll');
                }

                toggleMenuButton.addEventListener('click', toggleMenu);
                closeMenuButton.addEventListener('click', toggleMenu);

                document.querySelectorAll('.header__link').forEach(link => {
                    link.addEventListener('click', () => {
                        if (mobileMenu.classList.contains("is-open")) {
                            toggleMenu();
                        }
                    });
                });

                document.addEventListener('click', event => {
                    if (!toggleMenuButton.contains(event.target) && mobileMenu.classList.contains("is-open") && !mobileMenu.contains(event.target)) {
                        toggleMenu();
                    }
                });

                window.addEventListener('scroll', () => {
                    let activeSection = "home";
                    document.querySelectorAll(".section-scroll").forEach(section => {
                        if (window.scrollY >= section.offsetTop - section.clientHeight / 3) {
                            activeSection = section.id;
                        }
                    });

                    document.querySelectorAll(".header__link").forEach(navLink => {
                        if (navLink.href.includes(activeSection)) {
                            document.querySelector('.header__link.active').classList.remove('active');
                            navLink.classList.add('active');
                        }
                    });
                });


        </script>
    

</body>
</html>
