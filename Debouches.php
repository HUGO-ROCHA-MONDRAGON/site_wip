<!DOCTYPE html>
<html>
<head>


	

	<!---------------------------- Paramètres ----------------------------->
	<?php include("Documents/Param.php"); ?>
	
	<!----------------------------  Graphique  ---------------------------->

	<script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {

        var data = google.visualization.arrayToDataTable([
          ['Emploi', 'pc'],
          ['CDI',     43],
          ['CDD',      6],
          ['VIE',  5],
          ['Stage', 11],
          ["Poursuite d'études",    22],
		  ["Recherche d'emploi",    13]
        ]);

        var options = {
          title: 'Situation des étudiants de la promotion 2017 - 2018'
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));

        chart.draw(data, options);
      }
    </script>
	
	

    </head>
		
	
<body>
	<div id="bloc_page">
	<!---------------------------- En-tête de la page ----------------------------->
		<header>
		
		<!---------------------------- Bannière ----------------------------->

		<?php include("Documents/Banniere.php"); ?>
		
		<!---------------------------- Menu ----------------------------->
		
		<?php include("Documents/Menu.php"); ?>
		</header>
		
		
		<!---------------------------- Zone de l'image d'accueil  ----------------------------->
	
		<?php include("Documents/News.php"); ?>
		
		
	</div>	
	
	
	<!---------------------------- Contenu de la page  ----------------------------->
	
	
	
	<div id="bloc_page2">
	
		<section id="art_princ">
		
			<aside id="asid_nav">
			
			
			
				<div class="titre_coté">
					Débouchés
				</div>
				<img src="Images/bar.png" />
		
				
				<UL>
                    <LI> <a href="#Debouches" class="liens_nav"> Débouchés </a></LI>
                    <LI> <a href="#Temoignages" class="liens_nav"> Témoignages </a></LI>
				</UL>
			
			</aside>
		
			<article id="art">
				
				<h1 id="Debouches"> Débouchés </h1>
				
				<P> Le Master Ingénierie Économique & Financière de Dauphine a pour vocation de préparer ses étudiants aux métiers de la finance de marchés, de la gestion de risques et de la finance d’entreprise.
                    <br /> Ainsi, les élèves du Master 272 se destinent à des carrières très diversifiées parmi lesquels nous pouvons citer les métiers suivants : </P>
				
				<UL>
					<LI> Analyste crédit </LI>
					<LI> Analyste equity </LI>
					<LI> Analyste M&A </LI>
					<LI> Analyste quantitatif   </LI>
					<LI> Audit & Conseil</LI>
					<LI> Banquier privé  </LI>
					<LI> Broker </LI>
					<LI> Chargé d'études </LI>
					<LI> Consultant en stratégies financières </LI>
					<LI> Economiste de marché </LI>
					<LI> Gérant de portefeuille </LI>
                    <LI> Graduate analyst</LI>
					<LI> IT Quant </LI>
                    <LI> Négociateur taux</LI>
					<LI> Risk Manager </LI>
					<LI> Sales </LI>
					<LI> Structureur </LI>
					<LI> Trader... </LI>	
				</UL>
				
				
                        <P>  <h1 style="text-align:left;"> Quelques chiffres à la sortie du Master </h1></P>
                        <P> Une enquête sur les débouchés professionnels du Master 272 a été réalisée en novembre 2018 auprès des étudiants de la promotion 2017-2018.</P>
                        
				<div id="piechart" style="width: 600px; height: 300px;"></div>
                        
                        <P> Notons que 85% des étudiants estiment que leur poste actuel correspond à leurs attentes professionnelles.</P>

                        <P style="margin-bottom:3em;"> N’oublions pas que le Master 272 est très bien représenté à l’étranger où de plus en plus d’étudiants y réalisent de brillantes carrières.</P>

				
				
				<h1 id="Temoignages" style="margin-bottom:35px"> Témoignages </h1>
				
				
				<!--<P class="Temoignage_nom"> <B> Leslie Selamme </B> - promotion 2019/2020 </P>
                        <P class="Temoignage">  "Assistante Business Manager chez Natixis. </P>
												<br /> Blabla"-->
                        
                <P class="Temoignage_nom">  <B> Julien Saint Georges – M&A - Nomura </B> - promotion 2012/2013</P>
				<P class="Temoignage"> "Après un M1 IEF effectué en apprentissage chez Alcatel-Lucent, au sein de l’équipe Project Finance, j’ai choisi d’effectuer une année de césure avec un stage en Fonds Mezzanine à la BPI puis en Private Equity chez Edmond de Rothschild Investment Partners. 
				<br /> J’ai privilégié le Master 2 IEF pour la qualité et la technicité des enseignements en Corporate Finance, essentiellement dispensés par des professionnels.
				<br /> Suite à ce Master, je me suis orienté vers un stage de fin d’études en M&A dans l’équipe Environnement, Transport & Infrastructure de BNP Paribas, dont le Directeur intervient chaque année dans le Master dans le cadre du cours de M&A de Lionel Melka. 
                <br /> Diplômé de la promotion 2013, j’ai ainsi pu intégrer les processus de recrutement en M&A des principales banques internationales et je vais rejoindre prochainement l’équipe Investment Banking de Nomura en CDI."</P>
                        
                        
                <P class="Temoignage_nom">  <B> Marc GALLULA   </B> - promotion 2007/2008 </P>
                <P class="Temoignage">  "Je suis vendeur Taux, dérivés et structurés à la Banque Postale.
                <br /> Le master m’a apporté la maitrise des instruments dérivés et structurés de taux très utiles à mon activité de vendeur. L’aspect très quantitatif du master me permet d’être à l’aise avec les traders pour com¬prendre les pricing et répercuter l’information au client.</P>
                        
                <P class="Temoignage_nom"> <B> Jeremy GOLDMAN </B> - promotion 2006/2007 </P>
                <P class="Temoignage">  "Ingénieur Financier (Recherche Quantitative) chez BNP Paribas Assurance. 
				<br /> Mon travail consiste à effectuer une sélection/validation de modèles mathématiques puis, designer et implémenter des outils de pricing pour la structuration des produits financiers ou d’assurance complexes. 
				<br /> Le Master m’a apporté une première approche quantitative de la finance, via son programme assez dense. Il m’a aussi apporté les outils pour approfondir mes connaissances dans ce domaine ce que j’ai réalisé en poursuivant sur un second Master en Maths Appliquées."</P>

			</article>
					
		
		</section>

    </div>
	
</body>

<!-- Pied de page -->

<footer>
	
	<?php include("Documents/Pied_page.php"); ?>

</footer>



</html>


