<?php
/**
 * OpenShift S2I PHP Example
 * This simple PHP script checks for OpenShift/Kubernetes environment variables
 * and displays them, confirming a successful deployment.
 */

// Try to retrieve OpenShift/Kubernetes environment variables
$app_name = getenv('OPENSHIFT_BUILD_NAME') ?: 'S2I PHP App';
$node_name = getenv('KUBERNETES_NODE_NAME') ?: 'Localhost / Unknown Node';
$hostname = getenv('HOSTNAME') ?: 'localhost';

// Function to generate a consistent color based on the hostname/pod name
function get_color($hostname) {
    $hash = crc32($hostname);
    $r = ($hash & 0xFF0000) >> 16;
    $g = ($hash & 0x00FF00) >> 8;
    $b = $hash & 0x0000FF;
    // Lighten the color slightly for a pleasant border
    $r = min(255, $r + 50);
    $g = min(255, $g + 50);
    $b = min(255, $b + 50);
    return sprintf('#%02x%02x%02x', $r, $g, $b);
}

$color = get_color($hostname);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OpenShift Deployment: <?php echo htmlspecialchars($app_name); ?></title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background-color: #ffffff;
            border-left: 10px solid <?php echo $color; ?>;
            border-radius: 8px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            padding: 40px;
            max-width: 650px;
            width: 90%;
            transition: all 0.3s ease;
        }
        h1 {
            color: #1f2937;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 15px;
            margin-top: 0;
            font-size: 2rem;
            font-weight: 700;
        }
        p {
            margin: 15px 0;
            line-height: 1.6;
            color: #4b5563;
        }
        strong {
            color: #111827;
        }
        .env-var {
            background-color: #f3f4f6;
            padding: 15px;
            border-radius: 6px;
            font-family: monospace;
            display: block;
            white-space: pre-wrap;
            word-wrap: break-word;
            color: #374151;
            margin-top: 10px;
        }
        .openshift-info {
            font-size: 0.95rem;
            color: #6b7280;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px dashed #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>PHP App Deployed!</h1>

        <p>This is a successful deployment of a minimal PHP application on OpenShift. The deployment was achieved using the Source-to-Image (S2I) builder, which automatically detected your PHP code.</p>

        <p><strong>Container Hostname (Pod ID):</strong> <span class="env-var"><?php echo htmlspecialchars($hostname); ?></span></p>

        <p><strong>OpenShift Environment Details:</strong></p>
        <div class="env-var">
            <?php
            echo 'Application Name: ' . htmlspecialchars($app_name) . "\n";
            echo 'Kubernetes Node: ' . htmlspecialchars($node_name) . "\n";
            echo 'Current Server Time: ' . date('Y-m-d H:i:s T') . "\n";
            echo 'PHP Version: ' . phpversion() . "\n";
            ?>
        </div>

        <div class="openshift-info">
            <p><strong>Next Step:</strong> You can easily scale this application to multiple replicas using the CLI, and the colored border will change slightly for each pod:</p>
            <pre><code>oc scale --replicas=3 dc/<?php echo htmlspecialchars($app_name); ?></code></pre>
        </div>

    </div>
</body>
</html>
