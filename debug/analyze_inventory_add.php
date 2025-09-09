<?php
// Simple test to check inventory add API functionality and data mapping
echo "<h2>🔍 Inventory Add API Functionality Analysis</h2>\n";

// Check if config.php exists and is accessible
$config_path = '../config.php';
if (file_exists($config_path)) {
    echo "✅ config.php exists and accessible\n";
    require_once $config_path;
    
    // Test database connection
    try {
        $test_query = $pdo->query("SHOW TABLES LIKE 'inventory_equipment'");
        if ($test_query->fetch()) {
            echo "✅ inventory_equipment table exists\n";
            
            // Check table structure
            $structure_query = $pdo->query("DESCRIBE inventory_equipment");
            $columns = $structure_query->fetchAll(PDO::FETCH_COLUMN);
            
            echo "<h3>📋 Database Table Columns:</h3>\n";
            echo "<ul>\n";
            foreach ($columns as $column) {
                echo "<li>$column</li>\n";
            }
            echo "</ul>\n";
            
            // Now check the API file structure
            $api_file = '../api/v1/inventory_add.php';
            if (file_exists($api_file)) {
                echo "<h3>✅ API File Analysis:</h3>\n";
                
                $api_content = file_get_contents($api_file);
                
                // Check for required components
                $checks = [
                    'Session check' => strpos($api_content, "SESSION['access_token']") !== false,
                    'Database connection' => strpos($api_content, 'config.php') !== false,
                    'POST method check' => strpos($api_content, "REQUEST_METHOD") !== false,
                    'Required fields validation' => strpos($api_content, 'required_fields') !== false,
                    'Duplicate check' => strpos($api_content, 'property_number') !== false && strpos($api_content, 'serial_number') !== false,
                    'Insert query' => strpos($api_content, 'INSERT INTO inventory_equipment') !== false,
                    'JSON response' => strpos($api_content, 'json_encode') !== false,
                    'Error handling' => strpos($api_content, 'try') !== false && strpos($api_content, 'catch') !== false
                ];
                
                foreach ($checks as $check => $passed) {
                    echo ($passed ? "✅" : "❌") . " $check\n";
                }
                
                // Check field mapping between frontend and API
                echo "<h3>🔗 Field Mapping Analysis:</h3>\n";
                
                // Extract fields from API
                preg_match_all("/\\$_POST\\['([^']+)'\\]/", $api_content, $api_fields);
                $api_field_list = array_unique($api_fields[1]);
                
                echo "<p><strong>API Expected Fields (" . count($api_field_list) . "):</strong></p>\n";
                echo "<ul>\n";
                foreach ($api_field_list as $field) {
                    echo "<li>$field</li>\n";
                }
                echo "</ul>\n";
                
                // Check frontend form fields
                $frontend_file = '../itassess/add_assessment.php';
                if (file_exists($frontend_file)) {
                    $frontend_content = file_get_contents($frontend_file);
                    
                    // Look for the formData object in saveQuickEquipment function
                    preg_match('/formData = \{([^}]+)\}/s', $frontend_content, $form_data_match);
                    
                    if ($form_data_match) {
                        echo "<p><strong>✅ Frontend Form Data Object Found</strong></p>\n";
                        
                        // Extract field names from formData
                        preg_match_all('/([a-zA-Z_]+):\s*\$/', $form_data_match[1], $frontend_fields);
                        $frontend_field_list = array_unique($frontend_fields[1]);
                        
                        echo "<p><strong>Frontend Form Fields (" . count($frontend_field_list) . "):</strong></p>\n";
                        echo "<ul>\n";
                        foreach ($frontend_field_list as $field) {
                            echo "<li>$field</li>\n";
                        }
                        echo "</ul>\n";
                        
                        // Check for field mismatches
                        $missing_in_api = array_diff($frontend_field_list, $api_field_list);
                        $missing_in_frontend = array_diff($api_field_list, $frontend_field_list);
                        
                        if (empty($missing_in_api) && empty($missing_in_frontend)) {
                            echo "<p>🎉 <strong>Perfect field mapping - all fields match!</strong></p>\n";
                        } else {
                            if (!empty($missing_in_api)) {
                                echo "<p>⚠️ <strong>Fields in frontend but missing in API:</strong></p>\n";
                                echo "<ul>\n";
                                foreach ($missing_in_api as $field) {
                                    echo "<li>$field</li>\n";
                                }
                                echo "</ul>\n";
                            }
                            
                            if (!empty($missing_in_frontend)) {
                                echo "<p>⚠️ <strong>Fields in API but missing in frontend:</strong></p>\n";
                                echo "<ul>\n";
                                foreach ($missing_in_frontend as $field) {
                                    echo "<li>$field</li>\n";
                                }
                                echo "</ul>\n";
                            }
                        }
                    } else {
                        echo "<p>❌ Could not find formData object in frontend</p>\n";
                    }
                } else {
                    echo "<p>❌ Frontend file not found</p>\n";
                }
                
            } else {
                echo "❌ API file does not exist: $api_file\n";
            }
            
        } else {
            echo "❌ inventory_equipment table does not exist\n";
        }
        
    } catch (PDOException $e) {
        echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    }
    
} else {
    echo "❌ config.php not found at: $config_path\n";
}

echo "<h3>🎯 Summary:</h3>\n";
echo "<p>This analysis checks:</p>\n";
echo "<ul>\n";
echo "<li>✅ Database connectivity and table existence</li>\n";
echo "<li>✅ API file structure and components</li>\n";
echo "<li>✅ Field mapping between frontend form and API</li>\n";
echo "<li>✅ Required validation and error handling</li>\n";
echo "</ul>\n";

echo "<h3>🚀 Recommendations:</h3>\n";
echo "<ul>\n";
echo "<li>If all checks pass: The inventory add functionality should work correctly</li>\n";
echo "<li>If any checks fail: Review the specific failing components</li>\n";
echo "<li>Test the actual frontend by opening the assessment module and trying to add equipment</li>\n";
echo "</ul>\n";
?>
