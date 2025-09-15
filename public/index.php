<?php 

session_start();

require_once '../core/Router.php';

require_once '../src/controllers/MainController.php';

require_once '../src/controllers/LoginController.php';

require_once '../src/controllers/LogoutController.php';

require_once '../src/controllers/SubscribeController.php';

require_once '../src/controllers/PostSubscribeController.php';

require_once '../src/controllers/DeletePostController.php';

require_once '../src/controllers/EditPostController.php';

require_once '../src/controllers/PostEditPostController.php';

require_once '../src/controllers/CreatePostController.php';

require_once '../src/controllers/PostCreatePostController.php';

require_once "../src/models/Db.php";

require_once "../src/models/repositories/UsersRepository.php";

require_once "../src/models/repositories/PostsRepository.php";

require_once "../src/models/classes/User.php";

require_once "../src/models/classes/Post.php";


$router = new Router();
$router->start();