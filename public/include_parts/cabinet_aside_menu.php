<nav class="personal__nav">

  <ul class="personal__nav-list">

    <li class="personal__nav-i">
      <a class="personal__nav-personal"></a>
        <form method="post" name="form1" action="" enctype="multipart/form-data" class="profile__form">
          <div class="user__pic">
            <span>M</span>
<!--            <input type="file">-->
          </div>
        </form>
    </li>

    <li class="personal__nav-item">
      <a href="/public/Personal/cabinet.php" class="personal__nav-link">Мой кабинет</a>
    </li>
    <li class="personal__nav-item">
      <a href="" class="personal__nav-link">Statut club</a>
    </li>
    <li class="personal__nav-item">
      <a href="" class="personal__nav-link">Заказы</a>
    </li>
    <li class="personal__nav-item">
      <a href="" class="personal__nav-link">Избранные товары</a>
    </li>
    <li class="personal__nav-item">
      <a href="" class="personal__nav-link">Отзывы о товарах</a>
    </li>
<!--    <li class="personal__nav-item active">-->
<!--      <a href="" class="personal__nav-exit" name="exit-button">Выход</a>-->
<!--    </li>-->
    <li class="personal__nav-item active">
      <form
              action="../Personal/auth/auth.php"
              method="post"
              enctype="multipart/form-data"
              name="quitform"
              class="auth__form">
        <input
                type="submit"
                id="submit-button"
                name="exit-button"
                class="auth__form-submit g-btn-orange"
                value="Выйти"
        >
      </form>
    </li>

  </ul>
</nav>
