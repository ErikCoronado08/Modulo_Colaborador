<script setup>
import { reactive } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const files = reactive({
  ine: null,
  domicilio: null,
  foto: null,
  antecedentes: null,
})

const fileLabel = (name) => files[name]?.name || 'Seleccionar archivo'

const handleFileChange = (event, name) => {
  files[name] = event.target.files?.[0] || null
}

const submitDocuments = () => {
  // Simulación del envío de documentos
  // En lugar de ir al 'home', redirigimos a la pantalla de espera
  router.push({ name: 'espera-aprobacion' })
}
</script>

<template>
  <main class="documents-shell">
    <header class="header">
      <div class="logo">
        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-AokdUL8z2YaHPUM6VOHW53xZRVUPix.png" alt="JobHub Logo" />
        <div>
          <h2>JOB<span>HUB</span></h2>
          <small>Conectando oportunidades</small>
        </div>
      </div>
    </header>

    <section class="main-content">
      <div class="container">
        <div class="form-box">
          <div class="top-text">
            <small>Paso 2 de 2</small>
            <h1>Expediente de Seguridad y Documentación</h1>
            <p>Sube los documentos necesarios para validar tu cuenta.</p>
            <div class="progress"><div></div></div>
          </div>

          <div class="status">
            <h3>En revisión</h3>
            <p>Nuestro equipo validará tu información en breve.</p>
          </div>

          <form @submit.prevent="submitDocuments" class="document-form">
            <div class="document-list">
              <div class="document-item">
                <div class="doc-left">
                  <div class="doc-icon">📄</div>
                  <div class="doc-info">
                    <h4>INE / Identificación oficial</h4>
                    <p>PDF, JPG o PNG</p>
                  </div>
                </div>
                <label class="upload-btn">
                  {{ fileLabel('ine') }}
                  <input type="file" accept="image/*,.pdf" @change="(event) => handleFileChange(event, 'ine')" />
                </label>
              </div>
              <div class="document-item">
                <div class="doc-left">
                  <div class="doc-icon">🏠</div>
                  <div class="doc-info">
                    <h4>Comprobante de domicilio</h4>
                    <p>PDF, JPG o PNG</p>
                  </div>
                </div>
                <label class="upload-btn">
                  {{ fileLabel('domicilio') }}
                  <input type="file" accept="image/*,.pdf" @change="(event) => handleFileChange(event, 'domicilio')" />
                </label>
              </div>
              <div class="document-item">
                <div class="doc-left">
                  <div class="doc-icon">👤</div>
                  <div class="doc-info">
                    <h4>Foto de perfil</h4>
                    <p>Formato JPG o PNG</p>
                  </div>
                </div>
                <label class="upload-btn">
                  {{ fileLabel('foto') }}
                  <input type="file" accept="image/*" @change="(event) => handleFileChange(event, 'foto')" />
                </label>
              </div>
              <div class="document-item">
                <div class="doc-left">
                  <div class="doc-icon">🛡️</div>
                  <div class="doc-info">
                    <h4>Antecedentes no penales</h4>
                    <p>PDF, JPG o PNG</p>
                  </div>
                </div>
                <label class="upload-btn">
                  {{ fileLabel('antecedentes') }}
                  <input type="file" accept="image/*,.pdf" @change="(event) => handleFileChange(event, 'antecedentes')" />
                </label>
              </div>
            </div>
            <div class="notice">
              <h4>Importante</h4>
              <p>No podrás acceder completamente a la plataforma hasta que el administrador apruebe tu expediente.</p>
            </div>
            <button type="submit" class="submit-btn">Enviar expediente</button>
          </form>
        </div>
        <aside class="side">
          <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-ikt2PV0nO0UVtOq8c1VprQoRRL7pK.png" alt="Documentos" />
          <h2>Tu seguridad es nuestra <span>prioridad</span></h2>
          <div class="feature">
            <div class="feature-icon">🔒</div>
            <div><h4>Información protegida</h4><p>Tus documentos están cifrados y protegidos.</p></div>
          </div>
          <div class="feature">
            <div class="feature-icon">⚡</div>
            <div><h4>Validación rápida</h4><p>Revisamos tu expediente lo antes posible.</p></div>
          </div>
          <div class="feature">
            <div class="feature-icon">🔔</div>
            <div><h4>Notificaciones</h4><p>Recibirás actualizaciones del estado de tu solicitud.</p></div>
          </div>
          <div class="feature">
            <div class="feature-icon">💬</div>
            <div><h4>Soporte</h4><p>Nuestro equipo puede ayudarte en cualquier momento.</p></div>
          </div>
        </aside>
      </div>
    </section>
  </main>
</template>

<style scoped>
*{margin:0;padding:0;box-sizing:border-box;}
.documents-shell{
  --primary:#D96B1C;
  --primary-dark:#B1541A;
  --primary-soft:#FFF1E6;
  --surface:#FFFFFF;
  --text:#1F1F1F;
  --muted:#6B6B6B;
  min-height:100vh;
  background:#fff7f0;
  color:var(--text);
}
.header{width:100%;padding:18px 6%;display:flex;justify-content:space-between;align-items:center;background:var(--surface);border-bottom:1px solid rgba(0,0,0,.08);position:sticky;top:0;z-index:100;}
.logo{display:flex;align-items:center;gap:14px;}
.logo img{width:55px;height:55px;object-fit:contain;}
.logo h2{font-size:26px;font-weight:700;letter-spacing:1px;color:var(--text);}
.logo span{color:var(--primary);}
.logo small{color:var(--muted);}
.main-content{width:100%;display:flex;justify-content:center;padding:50px 20px;}
.container{width:100%;max-width:1250px;display:grid;grid-template-columns:1.1fr .7fr;gap:30px;}
.form-box{background:#fff;border:1px solid #e8e8e8;border-radius:24px;padding:35px;box-shadow:0 5px 25px rgba(0,0,0,.05);}
.top-text small{color:var(--primary);font-size:13px;font-weight:600;}
.top-text h1{font-size:33px;margin:10px 0;line-height:1.2;color:var(--text);}
.top-text p{color:var(--muted);font-size:14px;}
.progress{width:100%;height:7px;border-radius:30px;background:#e5e5e5;overflow:hidden;margin-top:18px;}
.progress div{width:100%;height:100%;background:var(--primary);}
.status{background:#F7F0E8;border:1px solid rgba(217,107,28,.2);border-radius:16px;padding:18px;margin:30px 0;}
.status h3{color:var(--primary);margin-bottom:5px;}
.status p{color:var(--muted);font-size:14px;}
.document-list{display:flex;flex-direction:column;gap:18px;}
.document-item{width:100%;background:#fff;border:1px solid #e8e8e8;border-radius:18px;padding:18px;display:flex;justify-content:space-between;align-items:center;gap:20px;transition:.3s;}
.document-item:hover{border-color:var(--primary);transform:translateY(-2px);box-shadow:0 5px 15px rgba(0,0,0,.05);}
.doc-left{display:flex;align-items:center;gap:16px;}
.doc-icon{width:55px;height:55px;border-radius:14px;background:var(--primary-soft);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:22px;}
.doc-info h4{font-size:15px;margin-bottom:4px;color:var(--text);}
.doc-info p{color:var(--muted);font-size:12px;}
.upload-btn{position:relative;overflow:hidden;padding:12px 20px;border-radius:12px;border:1px solid var(--primary);color:var(--primary);background:var(--surface);font-size:13px;cursor:pointer;transition:.3s;min-width:170px;text-align:center;}
.upload-btn:hover{background:var(--primary);color:var(--surface);}
.upload-btn input{position:absolute;inset:0;opacity:0;cursor:pointer;}
.notice{margin-top:25px;padding:18px;border-radius:16px;background:var(--surface);border:1px solid #e8e8e8;}
.notice h4{color:var(--primary);margin-bottom:8px;}
.notice p{color:var(--muted);font-size:13px;line-height:1.7;}
.submit-btn{width:100%;margin-top:28px;padding:18px;border:none;border-radius:12px;background:var(--primary);color:var(--surface);font-weight:600;font-size:15px;cursor:pointer;transition:.3s;}
.submit-btn:hover{background:var(--primary-dark);transform:translateY(-2px);}
.side{background:var(--surface);border:1px solid #e8e8e8;border-radius:24px;padding:35px;box-shadow:0 5px 25px rgba(0,0,0,.05);height:fit-content;}
.side img{width:100%;max-width:300px;display:block;margin:auto;}
.side h2{margin:25px 0;font-size:28px;line-height:1.3;color:var(--text);}
.side h2 span{color:var(--primary);}
.feature{display:flex;gap:15px;margin-bottom:25px;}
.feature-icon{min-width:48px;height:48px;border-radius:12px;background:var(--primary-soft);display:flex;justify-content:center;align-items:center;color:var(--primary);font-size:20px;}
.feature h4{margin-bottom:4px;color:#222;}
.feature p{color:var(--muted);font-size:13px;line-height:1.6;}
.footer{margin-top:50px;padding:30px 20px;text-align:center;border-top:1px solid #e8e8e8;background:var(--surface);}
.footer p{color:#777;font-size:13px;}
@media(max-width:1050px){.container{grid-template-columns:1fr;}.side{order:-1;}}
@media(max-width:768px){.header{padding:16px 20px;}.nav{display:none;}.logo h2{font-size:22px;}.form-box,.side{padding:24px;}.top-text h1{font-size:25px;}.document-item{flex-direction:column;align-items:flex-start;}.upload-btn{width:100%;}}
@media(max-width:480px){.top-text h1{font-size:22px;}.doc-left{align-items:flex-start;}.doc-icon{width:50px;height:50px;}}
</style>