<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Trajets - CocoVoit</title>
</head>
<body>
    <h1>Proposer un trajet</h1>
    <?php echo form_open('trajets/validate'); ?>

    <?php echo form_label('Départ', 'depart'); ?>							<br>
    <?php echo form_input('depart', set_value('depart'), 'required'); ?>	<br>
    <?php echo form_label('Arrivée', 'arrivee'); ?>							<br>
    <?php echo form_input('arrivee', set_value('arrivee'), 'required'); ?>	<br>
	
    <?php echo form_radio('frequence', 'unique', set_value('frequence') === 'unique', 'required'); ?>
    <?php echo form_label('Une seul fois', 'frequence'); ?>
	<br>
    <?php echo form_radio('frequence', 'regulier', set_value('frequence') === 'regulier', 'required'); ?>
    <?php echo form_label('Régulier', 'frequence'); ?>
	<br>	
    
	<?php echo form_label('Date', 'date'); ?>								<br>
    <?php echo form_input([ 'name' => 'date', 'type' => 'date']); ?>		<br>
    <?php echo form_label('Heure de départ', 'heure_depart'); ?>			<br>
    <?php echo form_input([ 'name' => 'heure_depart', 'type' => 'time']); ?><br>
    <?php echo form_label('Arrivée estimée', 'heure_arrivee'); ?>			<br>
    <?php echo form_input([ 'name' => 'heure_arrivee', 'type' => 'time']); ?><br>
    <?php echo form_label('Places proposées', 'places'); ?>					<br>
    <?php echo form_input([ 'name' => 'places', 'type' => 'number']); ?>	<br>
    <?php echo form_label('Prix par place', 'price'); ?>					<br>
    <?php echo form_input([ 'name' => 'price', 'type' => 'number']); ?>		<br>
	
    <?php if (isset($prefs)): ?>
        <?php foreach ($prefs as $valeur => $nom): ?>
            <?php echo form_checkbox($valeur); ?>
            <?php echo form_label($nom, $valeur); ?><br>
        <?php endforeach; ?>
    <?php endif; ?>

    <br>
    <?php echo form_submit("submit", "Suivant"); ?>
            
    <?php echo form_close(); ?>
</body>
</html>
