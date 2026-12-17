<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trajets - CocoVoit</title>
</head>
<body>
    <h1>Trajets</h1>
    <?php echo form_open('Trajets/index'); ?>

    <?php echo form_label('Départ', 'depart'); ?>
    <br>
    <?php echo form_input('depart', set_value('depart'), 'required'); ?>
    <br>
    <?php echo form_label('Arrivée', 'arrivee'); ?>
    <br>
    <?php echo form_input('arrivee', set_value('arrivee'), 'required'); ?>
    <br>
    <?php echo form_label('Date', 'date'); ?>
    <br>
    <?php echo form_input([ 'name' => 'date', 'type' => 'date']); ?>
    <br>
    <?php echo form_label('Heure de départ', 'depart'); ?>
    <br>
    <?php echo form_input([ 'name' => 'depart', 'type' => 'time']); ?>
    <br>
    <?php echo form_label('Arrivée estimée', 'arrivee'); ?>
    <br>
    <?php echo form_input([ 'name' => 'arrivee', 'type' => 'time']); ?>
    <br><br>
    <?php echo form_submit("submit", "Suivant"); ?>
    
    <?php echo form_close(); ?>
</body>
</html>
