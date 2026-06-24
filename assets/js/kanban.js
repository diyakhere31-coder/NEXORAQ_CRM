const columns = document.querySelectorAll('.lead-list');

columns.forEach(column => {

    new Sortable(column, {

        group: 'shared',

        animation: 150,

        onEnd: function(event) {

            let leadId = event.item.dataset.id;

            let newStage = event.to.dataset.stage;

            fetch('update-stage.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    lead_id: leadId,
                    stage: newStage
                })
            })
            .then(response => response.text())
            .then(data => {
                console.log(data);
            });

        }

    });

});