
        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        });
        
        // Sample employee data based on your database structure
       
        
        // Function to render table rows
       
                
                // Create avatar with initials if no image
              
       
        
        // Initial render
        
        
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const filteredData = employeeData.filter(employee => 
                employee.name.toLowerCase().includes(searchTerm) ||
                employee.email.toLowerCase().includes(searchTerm) ||
                employee.phone.includes(searchTerm) ||
                employee.idNumber.includes(searchTerm) ||
                employee.regNumber.toLowerCase().includes(searchTerm) ||
                employee.department.toLowerCase().includes(searchTerm) ||
                employee.position.toLowerCase().includes(searchTerm)
            );
            renderTable(filteredData);
        });
        
        // Department filter functionality
        document.getElementById('departmentFilter').addEventListener('change', function() {
            const department = this.value;
            const filteredData = department ? 
                employeeData.filter(employee => employee.department === department) : 
                employeeData;
            renderTable(filteredData);
        });
        
        // Status filter functionality
        document.getElementById('statusFilter').addEventListener('change', function() {
            const status = this.value;
            const filteredData = status ? 
                employeeData.filter(employee => employee.status === status) : 
                employeeData;
            renderTable(filteredData);
        });
        
    