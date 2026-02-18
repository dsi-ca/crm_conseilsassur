@extends('layout.header.console')
@section('content')
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">

                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">CRM - Conseilsassur</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"></a></li>
                                        <li class="breadcrumb-item active">Utilisateurs</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Liste des utilisateurs</h4>
                                    <p class="card-title">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>        
                                </div>
                            </div>
                        </div>    
                    </div>
                       <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="card-title mb-0 flex-grow-1">Base Example</h4>
                                    <div class="gap-2" style="display: flex; gap: 0.5rem;">
                                        <button type="button" class="btn btn-info btn-sm" id="addUserBtn">
                                            <i class="fas fa-plus"></i> Ajouter utilisateur
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm" id="exportExcelBtn">
                                            <i class="fas fa-file-excel"></i> Exporter Excel
                                        </button>
                                        <button type="button" class="btn btn-success btn-sm" id="exportPdfBtn">
                                            <i class="fas fa-file-pdf"></i> Exporter PDF
                                        </button>
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                                    <div class="mb-3 d-flex align-items-center gap-2">
                                        <label for="paginateSelect" class="form-label mb-0">Éléments par page:</label>
                                        <select id="paginateSelect" class="form-select" style="width: 100px;">
                                            <option value="3">3</option>
                                            <option value="5">5</option>
                                            <option value="10" selected>10</option>
                                            <option value="15">15</option>
                                            <option value="25">25</option>
                                        </select>
                                    </div>
                                    @php
                                        $users = [
                                            (object)['id' => 1, 'name' => 'Ahmed Ben Ali', 'email' => 'ahmed.benali@conseilassur.com', 'type_profil' => 'Admin', 'status' => 'actif', 'created_at' => new DateTime('2024-01-15')],
                                            (object)['id' => 2, 'name' => 'Fatima Kara', 'email' => 'fatima.kara@conseilassur.com', 'type_profil' => 'Utilisateur', 'status' => 'actif', 'created_at' => new DateTime('2024-02-10')],
                                            (object)['id' => 3, 'name' => 'Mohamed Zahra', 'email' => 'mohamed.zahra@conseilassur.com', 'type_profil' => 'Gestionnaire', 'status' => 'inactif', 'created_at' => new DateTime('2024-03-05')],
                                            (object)['id' => 4, 'name' => 'Leila Mansour', 'email' => 'leila.mansour@conseilassur.com', 'type_profil' => 'Admin', 'status' => 'actif', 'created_at' => new DateTime('2024-04-20')],
                                            (object)['id' => 5, 'name' => 'Karim Aziz', 'email' => 'karim.aziz@conseilassur.com', 'type_profil' => 'Utilisateur', 'status' => 'actif', 'created_at' => new DateTime('2024-05-12')],
                                            (object)['id' => 6, 'name' => 'Sara Medel', 'email' => 'sara.medel@conseilassur.com', 'type_profil' => 'Gestionnaire', 'status' => 'actif', 'created_at' => new DateTime('2024-01-15')],
                                            (object)['id' => 7, 'name' => 'Hassan Rami', 'email' => 'hassan.rami@conseilassur.com', 'type_profil' => 'Utilisateur', 'status' => 'inactif', 'created_at' => new DateTime('2024-02-10')],
                                            (object)['id' => 8, 'name' => 'Zainab Amor', 'email' => 'zainab.amor@conseilassur.com', 'type_profil' => 'Admin', 'status' => 'actif', 'created_at' => new DateTime('2024-03-05')],
                                            (object)['id' => 9, 'name' => 'Bilal Samir', 'email' => 'bilal.samir@conseilassur.com', 'type_profil' => 'Utilisateur', 'status' => 'actif', 'created_at' => new DateTime('2024-04-20')],
                                            (object)['id' => 10, 'name' => 'Nadia Sami', 'email' => 'nadia.sami@conseilassur.com', 'type_profil' => 'Gestionnaire', 'status' => 'inactif', 'created_at' => new DateTime('2024-05-12')],
                                            (object)['id' => 11, 'name' => 'Omar Khalil', 'email' => 'omar.khalil@conseilassur.com', 'type_profil' => 'Admin', 'status' => 'actif', 'created_at' => new DateTime('2024-01-15')],
                                            (object)['id' => 12, 'name' => 'Amira Zaki', 'email' => 'amira.zaki@conseilassur.com', 'type_profil' => 'Utilisateur', 'status' => 'actif', 'created_at' => new DateTime('2024-02-10')],
                                            (object)['id' => 13, 'name' => 'Tariq Salem', 'email' => 'tariq.salem@conseilassur.com', 'type_profil' => 'Utilisateur', 'status' => 'inactif', 'created_at' => new DateTime('2024-03-05')],
                                            (object)['id' => 14, 'name' => 'Hana Noor', 'email' => 'hana.noor@conseilassur.com', 'type_profil' => 'Admin', 'status' => 'actif', 'created_at' => new DateTime('2024-04-20')],
                                            (object)['id' => 15, 'name' => 'Fadel Hasan', 'email' => 'fadel.hasan@conseilassur.com', 'type_profil' => 'Gestionnaire', 'status' => 'actif', 'created_at' => new DateTime('2024-05-12')],
                                        ];
                                        $totalUsers = count($users);
                                    @endphp
                                        
                                    <div id="usersTable">
                                        @if(count($users) > 0)
                                        <div class="table-responsive">
                                            <table id="usersTableData" class="table table-striped table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Nom</th>
                                                        <th>Type de profil</th>
                                                        <th>Status</th>
                                                        <th>Date de création</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($users as $user)
                                                        <tr></tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @else
                                        <div class="alert alert-info" role="alert">
                                            Aucun utilisateur trouvé.
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Pagination Controls -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            <span id="paginationInfo"></span>
                                        </div>
                                        <nav>
                                            <ul id="paginationControls" class="pagination mb-0">
                                            </ul>
                                        </nav>
                                    </div>
                                </div><!-- end card-body -->
                            </div><!-- end card -->
                        </div>
                        <!-- end col -->
                    </div>
                    <!-- end row -->

                </div>
                <!-- container-fluid -->
            </div>

            <!-- Modal Ajouter Utilisateur -->
            <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addUserModalLabel">Ajouter un nouvel utilisateur</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="addUserForm">
                                <div class="mb-3">
                                    <label for="userName" class="form-label">Nom complet</label>
                                    <input type="text" class="form-control" id="userName" placeholder="Entrez le nom" required>
                                </div>
                                <div class="mb-3">
                                    <label for="userEmail" class="form-label">Identifiant</label>
                                    <input type="email" class="form-control" id="userEmail" placeholder="Entrez l'identifiant" required>
                                </div>
                                <div class="mb-3">
                                    <label for="userPassword" class="form-label">Mot de passe</label>
                                    <input type="password" class="form-control" id="userPassword" placeholder="Entrez le mot de passe" required>
                                </div>
                                <div class="mb-3">
                                    <label for="userTeam" class="form-label">Choisir une equipe</label>
                                    <select class="form-select" id="userTeam" required>
                                        <option value="" disabled selected>Choisissez une equipe</option>
                                        <option value="equipe1">Equipe 1</option>
                                        <option value="equipe2">Equipe 2</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="userProfile" class="form-label">Type de profil</label>
                                    <select class="form-select" id="userProfile" required>
                                        <option value="" disabled selected>Choisissez un profil</option>
                                        <option value="admin">Admin</option>
                                        <option value="user">Agent terrain</option>
                                         <option value="user">Agent Conseiller</option>
                                         <option value="user">Leader team</option>
                                    </select>
                                </div>
                                 <div class="mb-3">
                                    <label for="userStatus" class="form-label">Status du compte</label>
                                    <select class="form-select" id="userStatus" required>
                                        <option value="" disabled selected>Choisissez un status</option>
                                        <option value="active">Actif</option>
                                        <option value="inactive">Inactif</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-primary" id="saveUserBtn">Ajouter utilisateur</button>
                        </div>
                    </div>
                </div>
            </div>
    
            <!-- End Page-content -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © Velzon.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by Themesbrand
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->
<!-- End Content -->

 <!-- html2pdf for PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <!-- App js -->
    <script src="assets/js/app.js"></script>

    <script>
        // Pagination and table management
        const paginationModule = (() => {
            let allUsers = [];
            let currentPage = 1;
            let itemsPerPage = 10;
            const totalUsers = {{ $totalUsers }};

            // Initialize with Blade data
            @foreach($users as $user)
                allUsers.push({
                    id: {{ $user->id }},
                    name: '{{ $user->name }}',
                    email: '{{ $user->email }}',
                    type_profil: '{{ $user->type_profil }}',
                    status: '{{ $user->status }}',
                    date: '{{ $user->created_at->format("d/m/Y") }}'
                });
            @endforeach

            const getTotalPages = () => Math.ceil(allUsers.length / itemsPerPage);

            const getPaginatedUsers = () => {
                const startIndex = (currentPage - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                return allUsers.slice(startIndex, endIndex);
            };

            const renderTable = () => {
                const tableBody = document.querySelector('#usersTableData tbody');
                const paginatedUsers = getPaginatedUsers();
                
                tableBody.innerHTML = '';
                
                paginatedUsers.forEach(user => {
                    const statusBadge = user.status === 'actif' 
                        ? '<span class="badge bg-success">Actif</span>'
                        : '<span class="badge bg-danger">Inactif</span>';
                    
                    const row = `
                        <tr>
                            <td>${user.id}</td>
                            <td>${user.name}</td>
                            <td>${user.type_profil}</td>
                            <td>${statusBadge}</td>
                            <td>${user.date}</td>
                            <td>
                                <button class="btn btn-sm btn-info">Voir</button>
                                <button class="btn btn-sm btn-warning">Modifier</button>
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </td>
                        </tr>
                    `;
                    tableBody.innerHTML += row;
                });
                
                updatePaginationInfo();
                renderPaginationControls();
            };

            const updatePaginationInfo = () => {
                const startItem = (currentPage - 1) * itemsPerPage + 1;
                const endItem = Math.min(currentPage * itemsPerPage, allUsers.length);
                const info = `Affichage ${startItem} à ${endItem} sur ${allUsers.length} utilisateurs`;
                document.getElementById('paginationInfo').textContent = info;
            };

            const renderPaginationControls = () => {
                const paginationContainer = document.getElementById('paginationControls');
                paginationContainer.innerHTML = '';
                const totalPages = getTotalPages();

                // Previous button
                const prevBtn = document.createElement('li');
                prevBtn.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
                prevBtn.innerHTML = `<a class="page-link" href="javascript:void(0);" onclick="paginationModule.goToPage(${currentPage - 1})">Précédent</a>`;
                paginationContainer.appendChild(prevBtn);

                // Page numbers
                for (let i = 1; i <= totalPages; i++) {
                    const pageBtn = document.createElement('li');
                    pageBtn.className = `page-item ${i === currentPage ? 'active' : ''}`;
                    pageBtn.innerHTML = `<a class="page-link" href="javascript:void(0);" onclick="paginationModule.goToPage(${i})">${i}</a>`;
                    paginationContainer.appendChild(pageBtn);
                }

                // Next button
                const nextBtn = document.createElement('li');
                nextBtn.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
                nextBtn.innerHTML = `<a class="page-link" href="javascript:void(0);" onclick="paginationModule.goToPage(${currentPage + 1})">Suivant</a>`;
                paginationContainer.appendChild(nextBtn);
            };

            const goToPage = (page) => {
                const totalPages = getTotalPages();
                if (page >= 1 && page <= totalPages) {
                    currentPage = page;
                    renderTable();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            };

            const changeItemsPerPage = (newItemsPerPage) => {
                itemsPerPage = parseInt(newItemsPerPage);
                currentPage = 1;
                renderTable();
            };

            const exportToPdf = () => {
                const element = document.getElementById('usersTableData');
                const opt = {
                    margin: 10,
                    filename: 'utilisateurs_' + new Date().toISOString().slice(0, 10) + '.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2 },
                    jsPDF: { orientation: 'landscape', unit: 'mm', format: 'a4' }
                };
                html2pdf().set(opt).from(element).save();
            };

            const exportToExcel = () => {
                let csv = 'ID,Nom,Email,Date de création\n';
                
                // Add data rows
                allUsers.forEach(user => {
                    const escapedName = `"${user.name.replace(/"/g, '""')}"`;
                    const escapedEmail = `"${user.email.replace(/"/g, '""')}"`;
                    csv += `${user.id},${escapedName},${escapedEmail},${user.date}\n`;
                });
                
                // Create blob and download
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                const url = URL.createObjectURL(blob);
                
                link.setAttribute('href', url);
                link.setAttribute('download', 'utilisateurs_' + new Date().toISOString().slice(0, 10) + '.csv');
                link.style.visibility = 'hidden';
                
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            };

            const addUser = (name, email, date) => {
                if (name && email && date) {
                    const newId = Math.max(...allUsers.map(u => u.id), 0) + 1;
                    allUsers.push({
                        id: newId,
                        name: name,
                        email: email,
                        date: date
                    });
                    currentPage = 1;
                    renderTable();
                    return true;
                }
                return false;
            };

            return {
                init: () => {
                    renderTable();
                    
                    // Pagination select
                    document.getElementById('paginateSelect').addEventListener('change', (e) => {
                        changeItemsPerPage(e.target.value);
                    });
                    
                    // Add User button
                    document.getElementById('addUserBtn').addEventListener('click', () => {
                        const addUserModal = new bootstrap.Modal(document.getElementById('addUserModal'));
                        addUserModal.show();
                    });
                    
                    // Save User button
                    document.getElementById('saveUserBtn').addEventListener('click', () => {
                        const name = document.getElementById('userName').value;
                        const email = document.getElementById('userEmail').value;
                        const date = document.getElementById('userDate').value;
                        
                        if (name && email && date) {
                            // Convert date format from YYYY-MM-DD to DD/MM/YYYY
                            const dateParts = date.split('-');
                            const formattedDate = dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0];
                            
                            if (paginationModule.addUser(name, email, formattedDate)) {
                                // Reset form
                                document.getElementById('addUserForm').reset();
                                
                                // Close modal
                                const addUserModal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                                addUserModal.hide();
                                
                                // Show success message
                                alert('Utilisateur ajouté avec succès!');
                            }
                        } else {
                            alert('Veuillez remplir tous les champs!');
                        }
                    });
                    
                    // Export Excel button
                    document.getElementById('exportExcelBtn').addEventListener('click', exportToExcel);
                    
                    // Export PDF button
                    document.getElementById('exportPdfBtn').addEventListener('click', exportToPdf);
                },
                goToPage,
                changeItemsPerPage,
                exportToPdf,
                exportToExcel,
                addUser
            };
        })();

        // Initialize pagination on page load
        document.addEventListener('DOMContentLoaded', () => {
            paginationModule.init();
        });
    </script>
@endsection
<!-- section js -->
@section('extra-js')


@endsection



