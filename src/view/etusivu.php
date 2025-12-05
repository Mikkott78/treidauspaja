<?php $this->layout('template', ['title' => 'Etusivu']) ?>

<h1>Tervetuloa Tutustumaan ja Oppimaan</h1>

<p class="etusivu-teksti">
  TreidausPaja on teknisen analyysin treidausverstas, jossa harjoitellaan teknistä
  analyysiä ja kurinalaista päätöksentekoa. Kursseilla käydään läpi trendejä,
  breakouteja, tuki- ja vastustasoja sekä volyymin ja orderflow’n hyödyntämistä.
  <br><br>
  Alla oleva reaaliaikainen graafi antaa esimerkin siitä, miten markkinaa
  voidaan seurata ennen kuin oikea setup löytyy. Kurssilla pureudutaan tarkemmin
  ajankohdan valintaan, riskinhallintaan ja treidin dokumentointiin.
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
