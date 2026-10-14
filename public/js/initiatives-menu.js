
// Support pointer hover as well as Bootstrap's click/keyboard dropdown controls.
(() => {
 const menu = document.querySelector('#initiatives-dropdown');
 if (!menu || !window.bootstrap) return;
 const trigger = menu.querySelector('button');
 const dropdown = bootstrap.Dropdown.getOrCreateInstance(trigger);
 let timeout;
 menu.addEventListener('mouseenter', () => {
   if (!matchMedia('(min-width: 1200px) and (hover: hover)').matches) return;
   clearTimeout(timeout); dropdown.show();
 });
 menu.addEventListener('mouseleave', () => {
   timeout = setTimeout(() => { if (!menu.contains(document.activeElement)) dropdown.hide(); }, 180);
 });
})();
