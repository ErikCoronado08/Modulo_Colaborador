
<script setup>
</script>

<template>
  <main class="page agenda-page">
    <section class="page-header">
      <div>
        <p class="small-label">Agenda</p>
        <h1>Gestiona tus servicios programados</h1>
      </div>
      <div class="header-actions">
        <button class="ghost-button">Filtrar</button>
        <button class="button primary">+ Nuevo servicio</button>
      </div>
    </section>

    <section class="calendar-card">
      <div class="calendar-top">
        <div>
          <p class="small-label">Enero 2024</p>
          <strong>Visión semanal</strong>
        </div>
        <button class="ghost-button">Hoy</button>
      </div>
      <div class="week-days">
        <div class="day-item"><span>Lun</span><strong>13</strong></div>
        <div class="day-item"><span>Mar</span><strong>14</strong></div>
        <div class="day-item active"><span>Mié</span><strong>15</strong></div>
        <div class="day-item"><span>Jue</span><strong>16</strong></div>
        <div class="day-item"><span>Vie</span><strong>17</strong></div>
        <div class="day-item"><span>Sáb</span><strong>18</strong></div>
        <div class="day-item"><span>Dom</span><strong>19</strong></div>
      </div>
    </section>

    <section class="service-list">
      <div class="section-title">Servicios del día – Miércoles 15</div>
      <article class="service-card confirmed">
        <div class="service-color"></div>
        <div>
          <strong>María García</strong>
          <p>Limpieza profunda · Col. Roma Norte</p>
          <small>09:00 · Confirmado</small>
        </div>
        <span class="service-price">MXN</span>
      </article>
      <article class="service-card progress">
        <div class="service-color"></div>
        <div>
          <strong>Carlos Mendoza</strong>
          <p>Plomería básica · Col. Condesa</p>
          <small>12:30 · En progreso</small>
        </div>
        <span class="service-price">MXN</span>
      </article>
      <article class="service-card pending">
        <div class="service-color"></div>
        <div>
          <strong>Ana Rodríguez</strong>
          <p>Electricidad · Col. Polanco</p>
          <small>15:00 · Pendiente</small>
        </div>
        <span class="service-price">MXN</span>
      </article>
      <article class="service-card confirmed">
        <div class="service-color"></div>
        <div>
          <strong>Luis Hernández</strong>
          <p>Jardinería · Col. Del Valle</p>
          <small>17:30 · Confirmado</small>
        </div>
        <span class="service-price">MXN</span>
      </article>
    </section>
  </main>
</template>

<style scoped>
.page {
  display: grid;
  gap: 1.5rem;
  background: #fff7f0;
  padding: 1.5rem;
  color: #2b2118;
}

.page-header {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
  align-items: center;
  flex-wrap: wrap;
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.6);
  border-radius: 1.75rem;
  padding: 1.5rem 1.75rem;
  box-shadow: 0 20px 45px rgba(45, 28, 17, 0.05);
}

.page-header h1 {
  margin: 0.35rem 0 0;
  font-size: 2rem;
  color: #2b2118;
}

.small-label {
  margin: 0;
  color: #c85f10;
  font-size: 0.85rem;
  text-transform: uppercase;
  letter-spacing: 0.08em;
}

.header-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}

.button,
.ghost-button {
  border: 1px solid transparent;
  border-radius: 999px;
  padding: 0.95rem 1.35rem;
  font-size: 0.95rem;
  cursor: pointer;
}

.button.primary {
  background: linear-gradient(135deg, #f28729, #d6531d);
  color: #fff;
}

.ghost-button {
  background: #fff;
  color: #2b2118;
  border-color: rgba(232, 215, 198, 0.7);
}

.calendar-card,
.service-card {
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.65);
  border-radius: 1.75rem;
  padding: 1.5rem;
  box-shadow: 0 18px 30px rgba(45, 28, 17, 0.05);
}

.calendar-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.week-days {
  display: grid;
  grid-template-columns: repeat(7, minmax(0, 1fr));
  gap: 0.85rem;
  margin-top: 1rem;
}

.day-item {
  padding: 1rem;
  border-radius: 1.25rem;
  text-align: center;
  background: #fff7f0;
  color: #732d14;
}

.day-item.active {
  background: #f28729;
  color: #fff;
}

.day-item span,
.day-item strong {
  display: block;
}

.day-item span {
  font-size: 0.85rem;
  color: #c85f10;
}

.section-title {
  font-size: 1.1rem;
  font-weight: 700;
  margin: 0 0 1rem;
  color: #2b2118;
}

.service-card {
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 1rem;
  align-items: center;
}

.service-color {
  width: 12px;
  height: 100%;
  border-radius: 999px;
  background: #f28729;
}

.service-card {
  color: #2b2118;
}

.service-card strong,
.service-card p,
.service-card small,
.service-card .service-price {
  color: #2b2118;
}

.service-price {
  font-weight: 700;
}

.service-card.progress .service-color {
  background: #F2762E;
}

.service-card.pending .service-color {
  background: #732D14;
}

@media (max-width: 900px) {
  .week-days {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }
}
</style>
