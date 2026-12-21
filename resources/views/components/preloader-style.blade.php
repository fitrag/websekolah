<style>
  html.is-preloading,
  html.is-preloading body {
    overflow: hidden;
  }

  #site-preloader {
    position: fixed;
    inset: 0;
    z-index: 100000;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    color: #2b1b14;
    opacity: 1;
    visibility: visible;
    transition: opacity 0.4s ease, visibility 0.4s ease;
  }

  #site-preloader.is-hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  #site-preloader .sp-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    padding: 24px;
    text-align: center;
  }

  #site-preloader .sp-logo-wrap {
    position: relative;
    width: 112px;
    height: 112px;
    display: grid;
    place-items: center;
  }

  #site-preloader .sp-ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 3px solid rgba(var(--site-accent-rgb, 255, 88, 33), 0.16);
    border-top-color: var(--site-accent, #ff5821);
    border-right-color: var(--site-accent-light, #ff8a5c);
    animation: sp-spin 0.9s linear infinite;
    filter: drop-shadow(0 0 6px rgba(255, 255, 255, 0.9));
  }

  #site-preloader .sp-ring::after {
    content: '';
    position: absolute;
    inset: 9px;
    border-radius: 50%;
    border: 1px dashed rgba(43, 27, 20, 0.18);
  }

  #site-preloader .sp-logo {
    width: 82px;
    height: 82px;
    object-fit: contain;
    background: transparent;
    animation: sp-pulse 1.4s ease-in-out infinite;
    filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.28));
  }

  #site-preloader .sp-name {
    margin: 0;
    font-family: "Poppins", "Segoe UI", Arial, sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #2b1b14;
    text-shadow: 0 1px 2px rgba(255, 255, 255, 0.95), 0 0 12px rgba(255, 255, 255, 0.85);
  }

  #site-preloader .sp-sub {
    margin: -8px 0 0;
    font-family: "Open Sans", "Segoe UI", Arial, sans-serif;
    font-size: 0.72rem;
    color: rgba(43, 27, 20, 0.72);
    letter-spacing: 0.04em;
    text-shadow: 0 1px 2px rgba(255, 255, 255, 0.95), 0 0 10px rgba(255, 255, 255, 0.85);
  }

  #site-preloader .sp-bar {
    position: relative;
    width: 128px;
    height: 3px;
    border-radius: 999px;
    overflow: hidden;
    background: rgba(43, 27, 20, 0.14);
    box-shadow: 0 0 8px rgba(255, 255, 255, 0.85);
  }

  #site-preloader .sp-bar::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 45%;
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, var(--site-accent, #ff5821), var(--site-accent-lighter, #ffb38a));
    animation: sp-bar 1.05s ease-in-out infinite;
  }

  @keyframes sp-spin {
    to { transform: rotate(360deg); }
  }

  @keyframes sp-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.07); }
  }

  @keyframes sp-bar {
    0% { transform: translateX(-110%); }
    100% { transform: translateX(240%); }
  }

  @media (prefers-reduced-motion: reduce) {
    #site-preloader .sp-ring,
    #site-preloader .sp-logo,
    #site-preloader .sp-bar::after {
      animation: none;
    }
  }
</style>
<noscript>
  <style>#site-preloader { display: none !important; } html.is-preloading, html.is-preloading body { overflow: auto !important; }</style>
</noscript>
