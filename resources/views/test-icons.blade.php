<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Icon Test</title>
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .icon-test { margin: 10px 0; padding: 10px; border: 1px solid #ddd; }
        .icon-test i { margin-right: 10px; font-size: 1.5em; }
    </style>
</head>
<body>
    <h1>Icon Test Page</h1>
    
    <div class="icon-test">
        <i class="fas fa-chart-pie"></i> Dashboard Icon (fa-chart-pie)
    </div>
    
    <div class="icon-test">
        <i class="fas fa-folder-open"></i> Projects Icon (fa-folder-open)
    </div>
    
    <div class="icon-test">
        <i class="fas fa-building"></i> Organizations Icon (fa-building)
    </div>
    
    <div class="icon-test">
        <i class="fas fa-user"></i> Profile Icon (fa-user)
    </div>
    
    <div class="icon-test">
        <i class="fas fa-tasks"></i> Tasks Icon (fa-tasks)
    </div>
    
    <div class="icon-test">
        <i class="fas fa-users"></i> Users Icon (fa-users)
    </div>
    
    <div class="icon-test">
        <i class="fas fa-check-circle"></i> Check Circle Icon (fa-check-circle)
    </div>
    
    <div class="icon-test">
        <i class="fas fa-project-diagram"></i> Project Diagram Icon (fa-project-diagram)
    </div>
    
    <h2>Icon Sizes Test</h2>
    
    <div class="icon-test">
        <i class="fas fa-folder-open fa-xs"></i> Extra Small
        <i class="fas fa-folder-open fa-sm"></i> Small
        <i class="fas fa-folder-open"></i> Normal
        <i class="fas fa-folder-open fa-lg"></i> Large
        <i class="fas fa-folder-open fa-xl"></i> Extra Large
        <i class="fas fa-folder-open fa-2x"></i> 2x
    </div>
    
    <h2>Icon Colors Test</h2>
    
    <div class="icon-test">
        <i class="fas fa-folder-open" style="color: #007bff;"></i> Blue
        <i class="fas fa-folder-open" style="color: #28a745;"></i> Green
        <i class="fas fa-folder-open" style="color: #dc3545;"></i> Red
        <i class="fas fa-folder-open" style="color: #ffc107;"></i> Yellow
    </div>
    
    <script>
        // Test if Font Awesome is loaded
        document.addEventListener('DOMContentLoaded', function() {
            const testIcon = document.querySelector('.fas');
            if (testIcon) {
                const computedStyle = window.getComputedStyle(testIcon, ':before');
                const content = computedStyle.getPropertyValue('content');
                if (content && content !== 'none') {
                    console.log('✅ Font Awesome is loaded correctly');
                } else {
                    console.log('❌ Font Awesome is not loaded');
                }
            }
        });
    </script>
</body>
</html>
