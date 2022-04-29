<!-- Sidebar Navigation Left -->
<aside id="ms-side-nav" class="side-nav fixed ms-aside-scrollable ms-aside-left">
    <!-- Logo -->
    <div class="logo-sn ms-d-block-lg">
        <a class="pl-0 ml-0 text-center" href="index.html"> <img src="/dashboard/img/medboard-logo-216x62.png" alt="logo">
        </a>
        <a href="#" class="text-center ms-logo-img-link"> <img src="/dashboard/img/dashboard/doctor-3.png" alt="logo"></a>
        <h5 class="text-center text-white mt-2"></h5>
    </div>
    <br>
    <!-- Navigation -->
    <ul class="accordion ms-main-aside fs-14" id="side-nav-accordion">


        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#patient" aria-expanded="false"
                aria-controls="patient">
                <span><i class="fas fa-user"></i>Paciente</span>
            </a>
            <ul id="patient" class="collapse" aria-labelledby="patient" data-parent="#side-nav-accordion">
                <li> <a href="pages/patient/dados_paciente.html">Adicionar Paciente</a></li>
                <li> <a href="pages/patient/add-patient.html">Lista de Paciente</a></li>
            </ul>
        </li>

        <!-- Appointment -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#appointment" aria-expanded="false"
                aria-controls="appointment">
                <span><i class="far fa-check-square"></i>Triagem</span>
            </a>
            <ul id="appointment" class="collapse" aria-labelledby="appointment" data-parent="#side-nav-accordion">
                <li> <a href="pages/patient/triagem.html">Adicionar na Triagem</a> </li>
                <li> <a href="pages/appointment/appointment-list.html">Lista de Triagem</a> </li>
            </ul>
        </li>

        <!-- Notice -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#notice" aria-expanded="false"
                aria-controls="notice">
                <span><i class="far fa-file-alt"></i>Consultas</span>
            </a>
            <ul id="notice" class="collapse" aria-labelledby="notice" data-parent="#side-nav-accordion">
                <li> <a href="pages/patient/Consulta.html">Adicionar Consulta</a> </li>
                <li> <a href="pages/notice/notice-list.html">Lista de Consulta</a> </li>
            </ul>
        </li>
        <!-- /Notice -->
        <!-- Schedule -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#schedule" aria-expanded="false"
                aria-controls="schedule">
                <span><i class="fas fa-list-alt"></i>Exames</span>
            </a>
            <ul id="schedule" class="collapse" aria-labelledby="schedule" data-parent="#side-nav-accordion">
                <li> <a href="pages/patient/exames.html">Adicionar Exames</a> </li>
                <li> <a href="pages/tables/data-tables.html">Data tables</a> </li>
            </ul>
        </li>

        <!-- Human Resource -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#human-resource"
                aria-expanded="false" aria-controls="human-resource">
                <span><i class="far fa-user-circle"></i>Consulta Pré-Natal</span>
            </a>
            <ul id="human-resource" class="collapse" aria-labelledby="human-resource"
                data-parent="#side-nav-accordion">
                <li> <a href="pages/patient/maternidade.html">Paciente</a> </li>
                <li> <a href="pages/charts/morris-charts.html">Rece-Nascido</a> </li>
                <li> <a href="pages/tables/data-tables.html">Data tables</a> </li>
            </ul>
        </li>
        <!-- /Human Resource -->
        <!-- Bed -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#bed" aria-expanded="false"
                aria-controls="bed">
                <span><i class="fas fa-bed"></i>Banco de Urgência</span>
            </a>
            <ul id="bed" class="collapse" aria-labelledby="bed" data-parent="#side-nav-accordion">
                <li> <a href="pages/patient/bancoUrgencia.html">Adicionar Paciente</a> </li>
                <li> <a href="pages/patient/cuidadosIntensivo.html">Cuidados Intensivos</a> </li>
                <li> <a href="pages/patient/internamento.html">Adicionar o Internamento</a> </li>
                <li> <a href="pages/patient/transferencia.html">Transferência de Pacientes</a> </li>
                <li> <a href="pages/tables/data-tables.html">Data tables</a> </li>
            </ul>
        </li>


        <!-- Department -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#department" aria-expanded="false"
                aria-controls="department">
                <span><i class="fas fa-sitemap"></i>Morgue</span>
            </a>
            <ul id="department" class="collapse" aria-labelledby="department" data-parent="#side-nav-accordion">
                <li> <a href="pages/department/add-department.html">Adicionar o Corpo</a> </li>
                <li> <a href="pages/tables/data-tables.html">Data tables</a> </li>
            </ul>
        </li>
        <!-- /Department -->

        <!-- Report -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#report" aria-expanded="false"
                aria-controls="report">
                <span><i class="fas fa-file-alt"></i>Gestão de Stock</span>
            </a>
            <ul id="report" class="collapse" aria-labelledby="report" data-parent="#side-nav-accordion">
                <li> <a href="pages/report/patient-report.html">Entrada de Farmaco</a> </li>
                <li> <a href="pages/report/patient-report.html">Saída de Farmaco</a> </li>
                <li> <a href="pages/tables/data-tables.html">Data tables</a> </li>
            </ul>
        </li>
        <!-- /Report -->

        <!-- Doctor -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#doctor" aria-expanded="false"
                aria-controls="doctor">
                <span><i class="fas fa-stethoscope"></i>Recursos Humanos</span>
            </a>
            <ul id="doctor" class="collapse" aria-labelledby="doctor" data-parent="#side-nav-accordion">
                <li> <a href="pages/doctor/add-doctor.html">Cadastro de Funcionários</a> </li>
                <li> <a href="pages/tables/data-tables.html">Data tables</a> </li>
            </ul>
        </li>
        <!-- Doctor -->
        <!-- Payment -->
        <li class="menu-item">
            <a href="#" class="has-chevron" data-toggle="collapse" data-target="#payment" aria-expanded="false"
                aria-controls="payment">
                <span><i class="fas fa-credit-card"></i>Contabilidade</span>
            </a>
            <ul id="payment" class="collapse" aria-labelledby="payment" data-parent="#side-nav-accordion">
                <li> <a href="pages/payment/add-payment.html">Consulta</a> </li>
                <li> <a href="pages/payment/add-payment.html">Saida de Fármacos</a></li>
                <li> <a href="pages/tables/data-tables.html">Data tables</a> </li>
            </ul>
        </li>
        <!-- /Payment -->
    </ul>
</aside>
<!-- Sidebar Right -->
<aside id="ms-recent-activity" class="side-nav fixed ms-aside-right ms-scrollable">
    <div class="ms-aside-header">
        <ul class="nav nav-tabs tabs-bordered d-flex nav-justified mb-3" role="tablist">
            <li role="presentation" class="fs-12"><a href="#activityLog" aria-controls="activityLog"
                    class="active" role="tab" data-toggle="tab"> Activity Log</a></li>
            <li role="presentation" class="fs-12"><a href="#recentPosts" aria-controls="recentPosts" role="tab"
                    data-toggle="tab"> Settings </a></li>
            <li><button type="button" class="close ms-toggler text-center" data-target="#ms-recent-activity"
                    data-toggle="slideRight"><span aria-hidden="true">&times;</span></button></li>
        </ul>
    </div>
    <div class="ms-aside-body">
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade show" id="activityLog">
                <ul class="ms-activity-log">
                    <li>

                        <h6>Update 1.0.0 Pushed</h6>
                        <span> <i class="material-icons">event</i>1 January, 2020</span>
                        <p class="fs-14">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque
                            scelerisque diam non
                            nisi semper, ula in sodales vehicula....</p>
                    </li>
                    <li>
                        <div class="ms-btn-icon btn-pill icon btn-success">
                            <i class="flaticon-tick-inside-circle"></i>
                        </div>
                        <h6>Profile Updated</h6>
                        <span> <i class="material-icons">event</i>4 March, 2018</span>
                        <p class="fs-14">Curabitur purus sem, malesuada eu luctus eget, suscipit sed turpis.
                            Nam
                            pellentesque
                            felis vitae justo accumsan, sed semper nisi sollicitudin...</p>
                    </li>
                    <li>
                        <div class="ms-btn-icon btn-pill icon btn-warning">
                            <i class="flaticon-alert-1"></i>
                        </div>
                        <h6>Your payment is due</h6>
                        <span> <i class="material-icons">event</i>1 January, 2020</span>
                        <p class="fs-14">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque
                            scelerisque diam non
                            nisi semper, ula in sodales vehicula....</p>
                    </li>
                    <li>
                        <div class="ms-btn-icon btn-pill icon btn-danger">
                            <i class="flaticon-alert"></i>
                        </div>
                        <h6>Database Error</h6>
                        <span> <i class="material-icons">event</i>4 March, 2018</span>
                        <p class="fs-14">Curabitur purus sem, malesuada eu luctus eget, suscipit sed turpis.
                            Nam
                            pellentesque
                            felis vitae justo accumsan, sed semper nisi sollicitudin...</p>
                    </li>
                    <li>
                        <div class="ms-btn-icon btn-pill icon btn-info">
                            <i class="flaticon-information"></i>
                        </div>
                        <h6>Checkout what's Trending</h6>
                        <span> <i class="material-icons">event</i>1 January, 2020</span>
                        <p class="fs-14">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque
                            scelerisque diam non
                            nisi semper, ula in sodales vehicula....</p>
                    </li>
                    <li>
                        <div class="ms-btn-icon btn-pill icon btn-secondary">
                            <i class="flaticon-diamond"></i>
                        </div>
                        <h6>Your Dashboard is ready</h6>
                        <span> <i class="material-icons">event</i>4 March, 2018</span>
                        <p class="fs-14">Curabitur purus sem, malesuada eu luctus eget, suscipit sed turpis.
                            Nam
                            pellentesque
                            felis vitae justo accumsan, sed semper nisi sollicitudin...</p>
                    </li>
                </ul>
                <a href="#" class="btn btn-primary d-block"> View All </a>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="recentPosts">
                <h6>General Settings</h6>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Location Tracking</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox">
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Allow Notifications</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox">
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Allow Popups</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox" checked>
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
                <h6>Log Settings</h6>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Enable Logging</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox" checked>
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Audit Logs</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox">
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Error Logs</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox" checked>
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
                <h6>Advanced Settings</h6>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Enable Logging</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox" checked>
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Audit Logs</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox">
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
                <div class="ms-form-group">
                    <span class="ms-option-name fs-14">Error Logs</span>
                    <label class="ms-switch float-right">
                        <input type="checkbox" checked>
                        <span class="ms-switch-slider round"></span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</aside>
<!-- Main Content -->
