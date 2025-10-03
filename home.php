<!DOCTYPE html>
<html lang="en">

<head>
  <title>CSS Template</title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      color: #333;
      line-height: 1.6;
    }

    header {
      background-color: #3a86ff;
      padding: 15px 20px;
      text-align: center;
      color: white;
      font-weight: 600;
      box-shadow: 0 -4px 8px rgb(58 134 255 / 0.4);
      border-radius: 15px 15px 0 0;
      max-width: 960px;
      margin: 0 auto 30px;
    }

    section {
      max-width: 960px;
      margin: 0 auto 50px;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgb(0 0 0 / 0.1);
      overflow: hidden;
    }

    nav {
      float: left;
      width: 30%;
      background: #e0e7ff;
      padding: 30px 25px;
      height: 300px;
      border-right: 2px solid #3a86ff;
      border-radius: 12px 0 0 12px;
      font-weight: 600;
      color: #1e40af;
    }

    nav ul {
      list-style-type: none;
      padding: 0;
      margin: 0;
    }

    nav ul li {
      margin-bottom: 15px;
    }

    nav ul li a {
      text-decoration: none;
      color: #1e40af;
      font-size: 1.1rem;
      display: block;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    nav ul li a:hover,
    nav ul li a:focus {
      background-color: #3a86ff;
      color: white;
      outline: none;
    }

    article {
      float: left;
      width: 70%;
      padding: px 25px;
      background-color: #fefefe;
      height: 300px;
      overflow-y: auto;
      border-radius: 0 12px 12px 0;
      box-shadow: inset 0 0 10px rgb(58 134 255 / 0.1);
    }

    article h1 {
      margin-top: 0;
      color: #3a86ff;
      font-weight: 700;
    }

    section::after {
      content: "";
      display: table;
      clear: both;
    }

    footer {
      background-color: #3a86ff;
      padding: 20px 15px;
      text-align: center;
      color: white;
      font-weight: 600;
      box-shadow: 0 -4px 8px rgb(58 134 255 / 0.4);
      border-radius: 0px 0px 15px 15px;
      max-width: 960px;
      margin: auto;
    }

    @media (max-width: 600px) {

      nav,
      article {
        width: 100%;
        height: auto;
        float: none;
        border-radius: 12px;
        box-shadow: none;
        padding: 20px;
      }

      nav {
        border-right: none;
        margin-bottom: 20px;
      }

      section {
        box-shadow: none;
        border-radius: 0;
      }

      footer {
        border-radius: 0;
        max-width: 100%;
      }
    }
  </style>
</head>

<body>

  <header>
    <h2>Cities</h2>
  </header>

  <section>
    <nav>
      <ul>
        <li><a href="home.php?page=london"
            class="<?php echo ($_GET['page'] ?? '') === 'london' ? 'active' : ''; ?>">London</a></li>
        <li><a href="home.php?page=paris"
            class="<?php echo ($_GET['page'] ?? '') === 'paris' ? 'active' : ''; ?>">Paris</a></li>
        <li><a href="home.php?page=tokyo"
            class="<?php echo ($_GET['page'] ?? '') === 'tokyo' ? 'active' : ''; ?>">Tokyo</a></li>
      </ul>
    </nav>

    <article>
      <?php
      if (isset($_GET['page'])) {
        $page = $_GET['page'];
        switch ($page) {
          case 'london':
            include 'london.php';
            break;
          case 'paris':
            include 'paris.php';
            break;
          case 'tokyo':
            include 'tokyo.php';
            break;
        }
      }
      ?>
    </article>
  </section>

  <footer>
    <p>Footer</p>
  </footer>

</body>

</html>