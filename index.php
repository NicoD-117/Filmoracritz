<?php 
require_once __DIR__ . "/templates/header.php";
?>

<style>

  :root {
    --nf-red: #2f93cd;
    --nf-red-dark: #1b5e8c;
    --nf-violet: #8e44ad;
    --nf-glass: rgba(20, 40, 60, .55);
  }

  body {
    background: linear-gradient(135deg, #0f2027 0%, #203a43 35%, #2c5364 70%, #3a2c64 100%);
    background-attachment: fixed;
    min-height: 100vh;
    color: #fff;
  }

  body::before,
  body::after {
    content: "";
    position: fixed;
    z-index: -1;
    border-radius: 50%;
    filter: blur(90px);
    opacity: .45;
  }
  body::before { width: 420px; height: 420px; background: #2f93cd; top: -100px; left: -100px; }
  body::after  { width: 480px; height: 480px; background: #8e44ad; bottom: -150px; right: -120px; }

  footer, footer a { color: #e9eef3 !important; }
  footer { border-color: rgba(255,255,255,.15) !important; }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(25px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .fade-up { animation: fadeUp .9s ease both; }
  .delay-1 { animation-delay: .15s; }
  .delay-2 { animation-delay: .3s; }
  .delay-3 { animation-delay: .45s; }

  .nf-hero {
    position: relative;
    min-height: 85vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    color: #fff;
    background: linear-gradient(to right, rgba(15,32,39,.55) 30%, transparent 100%);
  }
  .nf-hero .container { position: relative; z-index: 2; }

  .nf-logo {
    max-width: 380px;
    width: 100%;
    height: auto;
    filter: brightness(0) invert(1) drop-shadow(0 0 18px rgba(47,147,205,.7));
  }

  .nf-hero h1 {
    font-weight: 800;
    letter-spacing: -1px;
    text-shadow: 2px 2px 14px rgba(0,0,0,.6);
  }
  .nf-hero h1 span {
    background: linear-gradient(90deg, #4db3f0, #b57edc);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }
  .nf-hero .lead {
    max-width: 540px;
    color: #d6dee6;
    text-shadow: 1px 1px 8px