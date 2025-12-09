document.addEventListener('DOMContentLoaded', function(){
  const drawer = document.getElementById('drawer');
  const openBtn = document.getElementById('openDrawer');
  const closeBtn = document.getElementById('closeDrawer');

  if (openBtn) openBtn.addEventListener('click', ()=> drawer.classList.add('open'));
  if (closeBtn) closeBtn.addEventListener('click', ()=> drawer.classList.remove('open'));
});
