<!-- Modal de Verificación de Correo Electrónico -->
<div class="modal fade" id="modalVerificacionCorreo" tabindex="-1" aria-labelledby="modalVerificacionCorreoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white py-3 rounded-top-4">
                <h5 class="modal-title fw-bold" id="modalVerificacionCorreoLabel">
                    <i class="fa-solid fa-envelope-circle-check me-2"></i>Verificación de Correo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btn-cerrar-modal-verif"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <div class="mb-2">
                        <i class="fa-solid fa-envelope-open-text fa-3x text-primary"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Confirmá tu dirección de correo</h5>
                    <p class="text-secondary small mb-1">
                        Ingresá los 6 dígitos que enviamos a:
                    </p>
                    <p class="fw-bold text-primary mb-2" id="texto-correo-destino-modal"></p>
                    <div class="fw-semibold text-danger small">
                        Tiempo restante: <span id="temporizador-modal-verif">15:00</span>
                    </div>
                </div>

                <div id="alerta-modal-verif" class="alert alert-danger d-none py-2 small text-start" role="alert"></div>

                <form id="form-codigo-modal" onsubmit="return false;">
                    <div class="d-flex justify-content-center gap-2 mb-3" id="inputs-codigo-modal-verif">
                        <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                        <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                        <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                        <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                        <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                        <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <button type="button" id="btn-confirmar-codigo-modal" class="btn btn-primary py-2 fw-bold">
                            <i class="fa-solid fa-circle-check me-2"></i>Verificar Código
                        </button>
                        <button type="button" id="btn-reenviar-codigo-modal" class="btn btn-link text-decoration-none small text-secondary">
                            <i class="fa-solid fa-rotate-right me-1"></i>¿No recibiste el código? Reenviar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
window.VerificadorCorreo = {
    modalInstance: null,
    correoObjetivo: '',
    contexto: 'registro',
    temporizadorInterval: null,
    tiempoRestante: 0,
    codigoActivo: false,
    correoVerificado: false,
    onVerificadoCallback: null,

    init: function(config) {
        config = config || {};
        this.contexto = config.contexto || 'registro';
        this.onVerificadoCallback = config.onVerificado || null;
        var modalEl = document.getElementById('modalVerificacionCorreo');
        if (modalEl && typeof bootstrap !== 'undefined') {
            this.modalInstance = new bootstrap.Modal(modalEl);
        }

        this.initInputs();
        this.initEventos();
    },

    cancelarCodigo: function() {
        this.codigoActivo = false;
        this.correoVerificado = false;
        if (this.temporizadorInterval) {
            clearInterval(this.temporizadorInterval);
            this.temporizadorInterval = null;
        }
        this.tiempoRestante = 0;
        this.correoObjetivo = '';
        $('#alerta-codigo-activo').addClass('d-none');
        $('#badge-correo-verificado').addClass('d-none');
        $('#alerta-modal-verif').addClass('d-none').text('');
        $('#temporizador-modal-verif').text('15:00');
        $('#badge-tiempo-restante').text('15:00');
        this.limpiarInputs();
        var modalEl = document.getElementById('modalVerificacionCorreo');
        if (this.modalInstance && modalEl && modalEl.classList.contains('show')) {
            this.modalInstance.hide();
        }
    },

    solicitarCodigo: function(correo, onEnviado, onError) {
        var self = this;
        self.correoObjetivo = correo;
        $('#alerta-modal-verif').addClass('d-none').text('');
        $('#texto-correo-destino-modal').text(correo);
        $('#temporizador-modal-verif').text('15:00');
        $('#badge-tiempo-restante').text('15:00');
        self.limpiarInputs();

        var btnReenviar = $('#btn-reenviar-codigo-modal');
        btnReenviar.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Enviando código...');

        $.ajax({
            url: '<?php echo BASE_URL; ?>VerificacionCorreo/enviarCodigo',
            type: 'POST',
            data: { correo: correo, contexto: self.contexto },
            dataType: 'json',
            success: function(res) {
                btnReenviar.prop('disabled', false).html('<i class="fa-solid fa-rotate-right me-1"></i>¿No recibiste el código? Reenviar');
                if (res.success) {
                    self.codigoActivo = true;
                    self.correoVerificado = false;
                    self.iniciarTemporizador(res.expira_en || 900);
                    if (self.modalInstance) {
                        self.modalInstance.show();
                    }
                    if (typeof onEnviado === 'function') onEnviado(res);
                } else {
                    self.codigoActivo = false;
                    if (typeof onError === 'function') onError(res.message);
                }
            },
            error: function() {
                btnReenviar.prop('disabled', false).html('<i class="fa-solid fa-rotate-right me-1"></i>¿No recibiste el código? Reenviar');
                if (typeof onError === 'function') onError('Error de conexión al enviar el código de verificación.');
            }
        });
    },

    verificarCodigo: function(onExito, onError) {
        var self = this;
        var codigo = '';
        $('.code-input-modal').each(function() {
            codigo += $(this).val();
        });

        if (!/^[0-9]{6}$/.test(codigo)) {
            $('#alerta-modal-verif').removeClass('d-none').text('El código debe contener exactamente 6 dígitos numéricos.');
            return;
        }

        var btn = $('#btn-confirmar-codigo-modal');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Verificando...');

        $.ajax({
            url: '<?php echo BASE_URL; ?>VerificacionCorreo/verificarCodigo',
            type: 'POST',
            data: { correo: self.correoObjetivo, codigo: codigo },
            dataType: 'json',
            success: function(res) {
                btn.prop('disabled', false).html('<i class="fa-solid fa-circle-check me-2"></i>Verificar Código');
                if (res.success) {
                    self.correoVerificado = true;
                    self.codigoActivo = false;
                    clearInterval(self.temporizadorInterval);
                    if (self.modalInstance) {
                        self.modalInstance.hide();
                    }
                    $('#alerta-codigo-activo').addClass('d-none');
                    $('#badge-correo-verificado').removeClass('d-none');
                    if (typeof onExito === 'function') onExito(res);
                    if (typeof self.onVerificadoCallback === 'function') self.onVerificadoCallback(self.correoObjetivo);
                } else {
                    $('#alerta-modal-verif').removeClass('d-none').text(res.message);
                    if (typeof onError === 'function') onError(res.message);
                }
            },
            error: function() {
                btn.prop('disabled', false).html('<i class="fa-solid fa-circle-check me-2"></i>Verificar Código');
                $('#alerta-modal-verif').removeClass('d-none').text('Error de conexión al verificar el código.');
            }
        });
    },

    reabrirModal: function() {
        if (this.codigoActivo && !this.correoVerificado) {
            $('#alerta-modal-verif').addClass('d-none').text('');
            $('#alerta-codigo-activo').addClass('d-none');
            if (this.modalInstance) {
                this.modalInstance.show();
            }
        }
    },

    iniciarTemporizador: function(segundos) {
        var self = this;
        clearInterval(self.temporizadorInterval);
        self.tiempoRestante = segundos;
        self.actualizarReloj();

        self.temporizadorInterval = setInterval(function() {
            self.tiempoRestante--;
            if (self.tiempoRestante <= 0) {
                clearInterval(self.temporizadorInterval);
                self.codigoActivo = false;
                $('#temporizador-modal-verif').text('00:00');
                $('#badge-tiempo-restante').text('00:00');
                $('#alerta-modal-verif').removeClass('d-none').text('El código ha expirado. Por favor, solicita uno nuevo.');
                $('#alerta-codigo-activo').addClass('d-none');
            } else {
                self.actualizarReloj();
            }
        }, 1000);
    },

    actualizarReloj: function() {
        var min = Math.floor(this.tiempoRestante / 60);
        var sec = this.tiempoRestante % 60;
        var texto = (min < 10 ? '0' : '') + min + ':' + (sec < 10 ? '0' : '') + sec;
        $('#temporizador-modal-verif').text(texto);
        $('#badge-tiempo-restante').text(texto);
    },

    limpiarInputs: function() {
        $('.code-input-modal').val('').first().focus();
    },

    initInputs: function() {
        var inputs = document.querySelectorAll('.code-input-modal');
        inputs.forEach(function(input, index) {
            input.addEventListener('input', function() {
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && input.value === '' && index > 0) {
                    inputs[index - 1].focus();
                    inputs[index - 1].value = '';
                }
            });
            input.addEventListener('focus', function() {
                input.select();
            });
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                var data = (e.clipboardData || window.clipboardData).getData('text').trim();
                if (/^[0-9]{6}$/.test(data)) {
                    inputs.forEach(function(inp, i) {
                        inp.value = data[i] || '';
                    });
                    inputs[5].focus();
                }
            });
        });
    },

    initEventos: function() {
        var self = this;
        $('#btn-confirmar-codigo-modal').off('click').on('click', function() {
            self.verificarCodigo();
        });

        $('#btn-reenviar-codigo-modal').off('click').on('click', function() {
            if (self.correoObjetivo) {
                self.solicitarCodigo(self.correoObjetivo);
            }
        });

        var modalEl = document.getElementById('modalVerificacionCorreo');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                // Si el código está activo pero aún no se verificó, mostrar la opción en el formulario
                if (self.codigoActivo && !self.correoVerificado) {
                    $('#alerta-codigo-activo').removeClass('d-none');
                } else {
                    $('#alerta-codigo-activo').addClass('d-none');
                }
            });
        }

        $(document).off('click', '#btn-reabrir-modal-codigo').on('click', '#btn-reabrir-modal-codigo', function() {
            self.reabrirModal();
        });
    }
};
</script>
