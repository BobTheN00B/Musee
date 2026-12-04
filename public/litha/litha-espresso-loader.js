const css = `
.litha-loader{--litha-cream:#fff8ed;--litha-ink:#261b17;--litha-red:#c83224;--litha-gold:#e5a84b;position:fixed;inset:0;z-index:10000;display:grid;place-items:center;padding:1rem;background:rgb(24 18 16 / .72);color:var(--litha-ink);font:500 1rem/1.5 system-ui,sans-serif}
.litha-loader[hidden]{display:none}.litha-loader__panel{position:relative;width:min(100%,29rem);padding:2rem 1.5rem 1.5rem;border-radius:1.25rem;background:var(--litha-cream);text-align:center;box-shadow:0 1.5rem 5rem #0008}.litha-loader__close{position:absolute;top:.65rem;right:.7rem;border:0;background:transparent;color:inherit;font-size:1.6rem;line-height:1;cursor:pointer}.litha-loader__brand{margin:0;color:var(--litha-red);font-size:.8rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase}.litha-loader__title{margin:.4rem 0 1.25rem;font-size:1.4rem}.litha-loader__machine{position:relative;width:10rem;height:8rem;margin:0 auto}.litha-loader__body{position:absolute;top:.5rem;left:1.25rem;width:7.5rem;height:5.7rem;border:4px solid #581e19;border-radius:1.1rem .7rem .4rem .4rem;background:var(--litha-red);box-shadow:inset -.8rem 0 #a5241c}.litha-loader__top{position:absolute;top:.1rem;left:1rem;width:8rem;height:1.1rem;border-radius:.5rem;background:#3d2822}.litha-loader__dial{position:absolute;top:2rem;left:2rem;width:1.4rem;height:1.4rem;border:4px solid var(--litha-gold);border-radius:50%;background:#fff2d6}.litha-loader__portafilter{position:absolute;top:3.3rem;left:4rem;width:3.7rem;height:.55rem;border-radius:1rem;background:#2c2522;transform:rotate(8deg)}.litha-loader__nozzle{position:absolute;top:4.7rem;left:5.35rem;width:.25rem;height:1rem;background:#382822}.litha-loader__stream{position:absolute;top:5.55rem;left:5.34rem;width:.28rem;height:1rem;background:linear-gradient(transparent,var(--litha-gold));transform-origin:top;animation:litha-pour .7s ease-in infinite}.litha-loader__cup{position:absolute;bottom:.1rem;left:4.55rem;width:1.9rem;height:1.55rem;overflow:hidden;border:3px solid #694539;border-top:0;border-radius:0 0 .45rem .45rem;background:#fff}.litha-loader__coffee{position:absolute;right:0;bottom:0;left:0;height:0%;background:linear-gradient(#9b5128,#492315);transition:height .25s ease}.litha-loader__status{min-height:1.5em;margin:.4rem 0;color:#493b34}.litha-loader__progress{height:.55rem;overflow:hidden;border-radius:999px;background:#e5dacf}.litha-loader__progress>span{display:block;width:0;height:100%;border-radius:inherit;background:var(--litha-red);transition:width .2s ease}.litha-loader__progress[hidden]{display:none}.litha-loader__percent{margin:.35rem 0 0;color:#493b34;font-size:.9rem}.litha-loader__percent[hidden]{display:none}@keyframes litha-pour{0%,100%{opacity:.55;transform:scaleY(.75)}50%{opacity:1;transform:scaleY(1.2)}}
@media(max-width:420px){.litha-loader__panel{padding:1.8rem 1rem 1rem}.litha-loader__title{font-size:1.2rem}}
@media(prefers-reduced-motion:reduce){.litha-loader__stream{animation:none;opacity:1}.litha-loader__coffee,.litha-loader__progress>span{transition:none}}
`;

const template = `<div class="litha-loader" hidden><section class="litha-loader__panel" role="dialog" aria-modal="true" aria-labelledby="litha-title" aria-describedby="litha-status"><button class="litha-loader__close" type="button" aria-label="Arrêter le chargement">×</button><p class="litha-loader__brand">Litha Espresso</p><h2 class="litha-loader__title" id="litha-title">Un instant, votre café arrive</h2><div class="litha-loader__machine" aria-hidden="true"><div class="litha-loader__top"></div><div class="litha-loader__body"><span class="litha-loader__dial"></span><span class="litha-loader__portafilter"></span></div><span class="litha-loader__nozzle"></span><span class="litha-loader__stream"></span><div class="litha-loader__cup"><span class="litha-loader__coffee"></span></div></div><p class="litha-loader__status" id="litha-status" role="status" aria-live="polite">Préparation en cours…</p><div class="litha-loader__progress" hidden><span></span></div><p class="litha-loader__percent" hidden></p></section></div>`;

export class LithaLoader {
  constructor(options = {}) {
    this.options = { title: 'Un instant, votre café arrive', message: 'Préparation en cours…', closeOnEscape: true, ...options };
    this.root = null;
  }
  mount(parent = document.body) {
    if (this.root) return this;
    if (!document.querySelector('[data-litha-styles]')) {
      const style = document.createElement('style'); style.dataset.lithaStyles = ''; style.textContent = css; document.head.append(style);
    }
    const holder = document.createElement('div'); holder.innerHTML = template; this.root = holder.firstElementChild;
    this.root.querySelector('.litha-loader__title').textContent = this.options.title;
    this.status = this.root.querySelector('.litha-loader__status'); this.fill = this.root.querySelector('.litha-loader__coffee');
    this.bar = this.root.querySelector('.litha-loader__progress'); this.barFill = this.bar.firstElementChild; this.percent = this.root.querySelector('.litha-loader__percent');
    this.root.querySelector('.litha-loader__close').addEventListener('click', () => this.stop());
    this.keyHandler = e => { if (e.key === 'Escape' && this.options.closeOnEscape && !this.root.hidden) this.stop(); };
    document.addEventListener('keydown', this.keyHandler); parent.append(this.root); return this;
  }
  start({ progress = null, message = this.options.message } = {}) {
    if (!this.root) this.mount();
    this.status.textContent = message; this.root.hidden = false; this.setProgress(progress);
    this.root.querySelector('.litha-loader__close').focus(); return this;
  }
  setProgress(value) {
    const determinate = Number.isFinite(value);
    this.bar.hidden = !determinate; this.percent.hidden = !determinate;
    if (!determinate) { this.fill.style.height = '35%'; return this; }
    const n = Math.max(0, Math.min(100, value)); this.barFill.style.width = `${n}%`; this.fill.style.height = `${n}%`; this.percent.textContent = `${Math.round(n)} %`; this.status.setAttribute('aria-label', `Chargement : ${Math.round(n)} %`); return this;
  }
  stop() { if (this.root) { this.root.hidden = true; this.root.querySelector('.litha-loader__close').blur(); } return this; }
  destroy() { this.stop(); document.removeEventListener('keydown', this.keyHandler); this.root?.remove(); this.root = null; return this; }
}
export default LithaLoader;
