<?php
    $message = filter_input(INPUT_GET,"message", FILTER_SANITIZE_SPECIAL_CHARS);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raccount - Social Media</title>

    <link rel="icon" href="../images/icon.png" />
    <link rel="stylesheet" href="..\style\icon\fontawesome-free-6.2.1-web\css/all.min.css">
    <script src="../js/app.js"></script>
    <script src="../js/answer.js"></script>

    <link rel="stylesheet" href="../style/style-connected.css">
</head>
<body>
    <nav>
        <div class="container">
            <h2 class="log">
                Raccount
            </h2>
            <div class="search-bar">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" placeholder="Que voulez vous rechercher?">
            </div>
            <div class="create">
                <label class="btn btn-primary" for="create-post">Create</label>
                <div class="profile-photo">
                    <img src="../images/profile-1.jpg">
                </div>
            </div>
        </div>
    </nav>


    <main>
        <div class="container">
            <!--==============LEFT===========-->
            <div class="left">
                <a class="profile">
                    <div class="profile-photo">
                        <img src="../images/profile-1.jpg">
                    </div>
                    <div class="handle">
                        <h4>Tolotra Ram</h4>
                        <p class="text-muted">
                            @day1
                        </p>
                    </div>
                </a>

                <!--=====SIDEBAR=====-->
                <div class="sidebar">
                    <a class="menu-item active">
                        <span><i class="fa-solid fa-house-chimney"></i></span><h3>Home</h3>
                    </a>

                    <a class="menu-item">
                        <span><i class="fa-solid fa-compass"></i></span><h3>Explore</h3>
                    </a>

                    <a class="menu-item" id="notifications">
                        <span><i class="fa-solid fa-bell"><small class="notification-count">9+</small></i></span><h3>Notifications</h3>
                        <!--=====Notification Pop up========-->
                        <div class="notifications-popup">
                            <div>
                                <div class="profile-photo">
                                    <img src="../images/profile-2.jpg">
                                </div>
                                <div class="notification-body">
                                    <b>Balahazo</b> accepted your friend request
                                    <small class="text-muted">2 DAYS AGO</small>
                                </div>
                            </div>
                            <div>
                                <div class="profile-photo">
                                    <img src="../images/profile-3.jpg">
                                </div>
                                 <div class="notification-body">
                                    <b>Kerman Benja</b> commented on your post
                                    <small class="text-muted">2 HOUR AGO</small>
                                </div>
                            </div>
                            <div>
                                <div class="profile-photo">
                                    <img src="../images/profile-4.jpg">
                                </div>
                                <div class="notification-body">
                                    <b>Manja BE</b> commented on a post you are tagged in
                                    <small class="text-muted">1 HOUR AGO</small>
                                </div>
                            </div>
                        </div>
                        <!--END of NOTIFICATION POP UP-->
                    </a>

                    <a class="menu-item" id="messages-notification"> 
                        <span><i class="fa-solid fa-envelope"><small class="notification-count">6</small></i></span><h3>Messages</h3>
                    </a>
                    
                    <a class="menu-item">
                        <span><i class="fa-solid fa-bookmark"></i></span><h3>Bookmarks</h3>
                    </a>

                    <a class="menu-item">
                        <span><i class="fa-solid fa-chart-line"></i></i></span><h3>Analytics</h3>
                    </a>

                    <a class="menu-item" id="theme">
                        <span><i class="fa-solid fa-palette"></i></i></span><h3>Theme</h3>
                    </a>

                    <a class="menu-item">
                        <span><i class="fa-solid fa-gear"></i></i></span><h3>Settings</h3>
                    </a>
                </div>
                <!--END OF SIDEBAR-->
                <label for="create-post" class="btn btn-primary">Create a post</label>
            </div>
        <!--===================END OF LEFT====================-->


        <!--=====================MIDDLE==============================-->
        <div class="middle">
            <!--==========STORIE==========-->
            <div class="stories">
                <div class="story">
                    <div class="profile-photo">
                        <img src="../images/profile-8.jpg">
                    </div>
                    <p classe="name">Your Story</p>
                </div>
                <div class="story">
                    <div class="profile-photo">
                        <img src="../images/profile-9.jpg">
                    </div>
                    <p classe="name">Kirikou le Petit</p>
                </div>
                <div class="story">
                    <div class="profile-photo">
                        <img src="../images/profile-10.jpg">
                    </div>
                    <p classe="name">Mia Tsilefa</p>
                </div>
                <div class="story">
                    <div class="profile-photo">
                        <img src="../images/profile-11.jpg">
                    </div>
                    <p classe="name">Chez DIATA</p>
                </div>
                <div class="story">
                    <div class="profile-photo">
                        <img src="../images/profile-12.jpg">
                    </div>
                    <p classe="name">Pasend</p>
                </div>
            </div>
            <!--=====================END OF STORIES====================-->
            <form class="create-post">
                <div class="profile-photo">
                    <img src="../images/profile-1.jpg">
                </div>
                <input type="text" placeholder="Quelque chose à partager Tolotra?" id="create-post">
                <input type="submit" value="Post" class="btn btn-primary">
            </form>

            <!--===============ACTUALITE============-->
            <div class="feeds">
                <!--===============ACTUALITE RAPIDE============-->
                <div class="feed">
                    <div class="head">
                        <div class="user">
                            <div class="profile-photo">
                                <img src="../images/profile-13.jpg">
                            </div>
                            <div class="ingo">
                                <h3>Lana Deldel</h3>
                                <small>Analakely, 15 MINUTES AGO</small>
                            </div>
                        </div>
                        <span class="edit">
                            <i class="fa-solid fa-ellipsis"></i>
                        </span>
                    </div>

                    <div class="photo">
                        <img src="../images/feed-1.jpg">
                    </div>

                    <div class="action-buttons">
                        <div class="interaction-buttons">
                            <span><i class="fa-solid fa-fire"></i></span>
                            <span><i class="fa-solid fa-comment"></i></span>
                            <span><i class="fa-solid fa-share"></i></span>
                        </div>
                        <div class="bookmark">
                            <span><i class="fa-regular fa-bookmark"></i></span>
                        </div>    
                    </div>
                    

                    <div class="liked-by">
                        <span><img src="../images/profile-11.jpg"></span>
                        <span><img src="../images/profile-11.jpg"></span>
                        <span><img src="../images/profile-11.jpg"></span>
                        <p>Liked by <b>Rakoto</b> and <b>205 other persons</b></p>
                    </div>

                    <div class="caption">
                        <p><b>Lana Deldel</b> Tena manao</p>
                    </div>
                    <div class="comment text-muted">See other</div>
                </div>
                <!--=================FIN D'ACTUALITE===================-->
            </div>
            <!--=====================END=================================-->
        </div>
        <!--======================END OF MIDLE==========-->

            <!--==============RIGHTT===========-->
            <div class="right">
                <div class="messages">
                    <div class="heading">
                        <h4>Messages</h4><i class="fa-regular fa-pen-to-square"></i>
                    </div>
                    <!--========BAR DE RECHERCHE DE CONVERSATION=======-->
                    <div class="search-bar">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" placeholder="Search messages" id="messages-search">
                    </div>
                    <!--========Message Menu=======-->
                    <div class="category">
                        <h6 class="active">Primary</h6>
                        <h6>General</h6>
                        <h6 class="message-requests">Requests(7)</h6>
                    </div>
                    <!--========Message=======-->
                    <div class="message">
                        <div class="profile-photo">
                            <img src="../images/profile-17.jpg">
                        </div>
                        <div class="message-body">
                            <a href="../message/message.html">
                            <h5>Ziak</h5>
                            <p class="text-muted">Just woke up bro</p>
                        </a>
                        </div>
                    </div>

                    <!--=========Message========-->
                    <div class="message">
                        <a href="../message/message_1.html"><div class="profile-photo">
                            <img src="../images/profile-12.jpg">
                        </div>
                        <div class="message-body">
                            <h5>Kylie Jenner</h5>
                            <p class="text-muted">Hello handsome</p>
                        </a>
                        </div>
                    </div>
                

                    <!--=========Message========-->
                    <div class="message">
                        <a href="../message/message_2.html"><div class="profile-photo">
                            <img src="../images/profile-14.jpg">
                        </div>
                        <div class="message-body">
                            <h5>Vin Sans-Plomb</h5>
                            <p class="text-muted">Omeko poteau 2 elah</p>
                        </a>
                        </div>
                    </div>
                </div>
                <!--=================================FIN    Message=======================================-->

                <!--========DEMANDE D'ajout=======-->
                <div class="friend-requests">
                    <h4>Requests</h4>
                    <div class="request">
                        <div class="info">
                            <div class="profile-photo">
                                <img src="../images/profile-13.jpg">
                            </div>
                            <div>
                                <h5>Bajaja</h5>
                                <p class="text-muted">8 mutual friends</p>
                                
                                </div>
                            </div>
                            <div class="action">
                                <button class="btn btn-primary">
                                    Accept
                                </button>
                                <button class="btn">
                                    Decline
                                </button>
                        </div>
                    </div>
                </div>
            </div>
            <!--================END OF RIGHTT===========-->
        </div>
    </main>

<!--=========CUSTOMIZATION DE THEME=========-->
<div class="customize-theme">
    <div class="card">
        <h2>Choose your theme</h2>
        <p class="text-muted">Set your font, color, and background</p>

        <!--=========POLICe=========-->
        <div class="font-size">
            <h4>Font Size</h4>
            <div>
                <h6>Aa</h6>
                <div class="choose-size">
                    <span class="font-size-1"></span>
                    <span class="font-size-2"></span>
                    <span class="font-size-3"></span>
                    <span class="font-size-4"></span>
                    <span class="font-size-5"></span>
                </div>
                <h3>Aa</h3>
            </div>
        </div>

        <!--=========Couleur=========-->
        <div class="color">
            <h4>Color</h4>
            <div class="choose-color">
                <span class="color-1 active"></span>
                <span class="color-2"></span>
                <span class="color-3"></span>
                <span class="color-4"></span>
                <span class="color-5"></span>
            </div>
        </div>

        <!--=========Fonds=========-->
        <div class="background">
            <h4>Background</h4>
            <div class="choose-bg">
                <div class="bg-1 active">
                    <span></span>
                    <h5 for="bg-1">Light</h5>
                </div>
                <div class="bg-2">
                    <span></span>
                    <h5 for="bg-2">Dim</h5>
                </div>
                <div class="bg-3">
                    <span></span>
                    <h5 for="bg-3">Lights Out</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../js/index.js"></script>
</body>
</html>