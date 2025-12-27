// var jsvhover = function()
// {
// 	var menuDiv = document.getElementById("vertical-multilevel-menu");
// 	if (!menuDiv)
// 		return;
//
//   var nodes = menuDiv.getElementsByTagName("li");
//   for (var i=0; i<nodes.length; i++)
//   {
//     nodes[i].onmouseover = function()
//     {
//       this.className += " jsvhover";
//     }
//
//     nodes[i].onmouseout = function()
//     {
//       this.className = this.className.replace(new RegExp(" jsvhover\\b"), "");
//     }
//   }
// }
//
// if (window.attachEvent)
// 	window.attachEvent("onload", jsvhover);


// const navLink = document.querySelector('.personal__nav-link')
//
// navLink.addEventListener('click', () => {
//     navLink.classList.add('selected');
// });


const navItems = document.querySelectorAll('.personal__nav-item')

navItems.forEach((navItem) => {
    navItem.addEventListener('click', (e) => {
       document.querySelector('.active')?.classList.remove('active');
        navItem.classList.toggle('active');
   });
});

//
// $(document).ready(function () {
//     $("li").on('click', (e) => {
//        e.preventDefault();
//     });
// });
