
    <!-- ============= SCRIPTS ============= -->
    <!-- <script src="assets/main.js" defer></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ============= Alertify Js ============= -->
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/alertify.min.js"></script>

    <script>

        alertify.set('notifier','position', 'top-right');
        
        <?php if(isset($_SESSION['message'])) {?>
            alertify.success('<?= $_SESSION['message'] ?>');
        <?php 
            unset($_SESSION['message']);
        }
        ?>

    </script>
</body>
</html>