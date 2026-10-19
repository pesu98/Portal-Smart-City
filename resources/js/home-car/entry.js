const initialized = new WeakSet();
const motion = matchMedia('(prefers-reduced-motion: reduce)');
export function initializeMobilityCar(scope = document) {
 if (motion.matches) return;
 scope.querySelectorAll('[data-mobility-car]').forEach(host => {
  if (initialized.has(host) || host.closest('[data-mobility-entrance]')?.dataset.mobilityEntrance !== 'pending') return;
  initialized.add(host);
  import('./scene.js').then(({ startCar }) => {
   if (!motion.matches && host.isConnected) startCar(host, motion);
  }).catch(() => {
   host.dataset.state = 'unavailable';
   const hero = host.closest('[data-mobility-entrance]');
   if (hero) {
    hero.dataset.mobilityEntrance = 'fallback';
    hero.dispatchEvent(new Event('mobility-entrance-fallback'));
   }
  });
 });
}
initializeMobilityCar();
