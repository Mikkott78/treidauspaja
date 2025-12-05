<?php $this->layout('template', ['title' => 'Etusivu']) ?>

<h1>Tervetuloa Oppimaan ja tutustumaan</h1>

<p>
  TreidausPaja on teknisen analyysin treidausverstas, jossa harjoitellaan teknistä
  analyysiä ja kurinalaista päätöksentekoa. Kursseilla käydään läpi trendausta,
  breakouteja, tuki- ja vastustasoja sekä volyymin ja orderflow’n hyödyntämistä.


  Alla oleva reaaliaikainen graafi antaa esimerkin siitä, miten markkinaa
  voidaan seurata ennen kuin asetelma täyttyy. Kurssilla pureudutaan tarkemmin
  ajankohdan valintaan, riskinhallintaan ja setupin dokumentointiin.
</p>

<div class="chart-wrapper">
  <div class="tradingview-widget-container">
    <div id="tradingview_chart"></div>
  </div>
</div>

<p style="text-align:center; margin-top:1.5rem;">
  <a href="kurssit" class="button">Siirry kursseille</a>
</p>

<script type="text/javascript" src="https://s3.tradingview.com/tv.js"></script>
<script type="text/javascript">
  new TradingView.widget({
    width: "100%",
    height: 420,
    symbol: "BINANCE:BTCUSDT",
    interval: "60",
    timezone: "Etc/UTC",
    theme: "dark",
    style: "1",
    locale: "fi",
    hide_top_toolbar: false,
    hide_legend: false,
    container_id: "tradingview_chart"
  });
</script>
