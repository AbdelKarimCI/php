<template>
    <form :action="submitUrl" method="POST" @submit.prevent="handleSubmit">
        <input type="hidden" name="_token" :value="csrfToken" />
        <input v-if="method !== 'POST'" type="hidden" name="_method" :value="method" />

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">Numéro</label>
                <input type="text" name="numero" class="form-control" v-model="form.facture.numero" required />
            </div>
            <div class="col-md-3">
                <label class="form-label">Client</label>
                <select name="client_id" class="form-select" v-model="form.facture.client_id" required>
                    <option value="" disabled>Choisir un client</option>
                    <option v-for="client in clients" :key="client.id" :value="client.id">
                        {{ client.nom }} ({{ client.identifiant }})
                    </option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date d'émission</label>
                <input type="date" name="date_emission" class="form-control" v-model="form.facture.date_emission" required />
            </div>
            <div class="col-md-3">
                <label class="form-label">Statut</label>
                <select name="etat" class="form-select" v-model="form.facture.etat">
                    <option v-for="status in statuses" :key="status.value" :value="status.value">
                        {{ status.label }}
                    </option>
                </select>
            </div>
            <div class="col-md-3" v-if="form.facture.etat === 'paid'">
                <label class="form-label">Date de paiement</label>
                <input type="date" name="date_paiement" class="form-control" v-model="form.facture.date_paiement" />
            </div>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 20%">Produit</th>
                        <th style="width: 25%">Désignation</th>
                        <th style="width: 10%" class="text-end">Quantité</th>
                        <th style="width: 15%" class="text-end">Prix (€)</th>
                        <th style="width: 15%" class="text-end">Total (€)</th>
                        <th style="width: 15%"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(detail, index) in form.details" :key="detail.uid">
                        <td>
                            <select class="form-select" :name="`details[${index}][produit_reference]`" v-model="detail.produit_reference" @change="syncProduit(detail)">
                                <option value="" disabled>Choisir</option>
                                <option v-for="produit in produits" :key="produit.id" :value="produit.reference">
                                    {{ produit.reference }}
                                </option>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control" :name="`details[${index}][designation]`" v-model="detail.designation" />
                        </td>
                        <td class="text-end">
                            <input type="number" min="1" class="form-control text-end" :name="`details[${index}][quantite]`" v-model.number="detail.quantite" @input="recalculate(detail)" />
                        </td>
                        <td class="text-end">
                            <input type="number" step="0.01" min="0" class="form-control text-end" :name="`details[${index}][prix_unitaire]`" v-model.number="detail.prix_unitaire" @input="recalculate(detail)" />
                        </td>
                        <td class="text-end">
                            <input type="number" step="0.01" class="form-control text-end" :name="`details[${index}][total_ligne]`" :value="detail.total_ligne.toFixed(2)" readonly />
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-outline-danger" @click="removeDetail(index)" v-if="form.details.length > 1">
                                Supprimer
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <button type="button" class="btn btn-outline-primary" @click="addDetail">Ajouter une ligne</button>
            <div class="fs-5 fw-semibold">Total HT : {{ totalHT.toFixed(2) }} €</div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary" :disabled="submitting">
                <span v-if="submitting" class="spinner-border spinner-border-sm me-2"></span>
                Enregistrer
            </button>
        </div>
    </form>
</template>

<script>
export default {
    props: {
        submitUrl: { type: String, required: true },
        method: { type: String, default: 'POST' },
        csrfToken: { type: String, required: true },
        initial: { type: Object, required: true },
    },
    data() {
        const facture = {
            numero: this.initial.facture?.numero ?? '',
            client_id: this.initial.facture?.client_id ?? '',
            etat: this.initial.facture?.etat ?? this.initial.defaultStatus ?? 'draft',
            date_emission: this.initial.facture?.date_emission ?? new Date().toISOString().slice(0, 10),
            date_paiement: this.initial.facture?.date_paiement ?? null,
        };

        const details = (this.initial.details ?? []).map(detail => this.normalizeDetail(detail));

        return {
            form: {
                facture,
                details: details.length ? details : [this.emptyDetail()],
            },
            clients: this.initial.clients ?? [],
            produits: this.initial.produits ?? [],
            statuses: this.initial.statuses ?? [],
            submitting: false,
        };
    },
    computed: {
        totalHT() {
            return this.form.details.reduce((sum, detail) => sum + (detail.total_ligne || 0), 0);
        },
    },
    methods: {
        emptyDetail() {
            return {
                uid: this.uuid(),
                produit_reference: '',
                designation: '',
                quantite: 1,
                prix_unitaire: 0,
                total_ligne: 0,
            };
        },
        normalizeDetail(detail) {
            const line = this.emptyDetail();

            return {
                ...line,
                uid: detail.uid ?? this.uuid(),
                produit_reference: detail.produit_reference ?? '',
                designation: detail.designation ?? '',
                quantite: Number(detail.quantite ?? 1),
                prix_unitaire: Number(detail.prix_unitaire ?? 0),
                total_ligne: Number(detail.total_ligne ?? 0),
            };
        },
        addDetail() {
            this.form.details.push(this.emptyDetail());
        },
        removeDetail(index) {
            this.form.details.splice(index, 1);
        },
        syncProduit(detail) {
            const produit = this.produits.find(p => p.reference === detail.produit_reference);
            if (produit) {
                detail.designation = produit.designation;
                detail.prix_unitaire = Number(produit.prix_unitaire ?? 0);
            }
            this.recalculate(detail);
        },
        recalculate(detail) {
            const quantity = Number(detail.quantite ?? 0);
            const price = Number(detail.prix_unitaire ?? 0);
            detail.total_ligne = Math.round(quantity * price * 100) / 100;
        },
        handleSubmit(event) {
            if (this.submitting) {
                return;
            }

            this.form.details.forEach(this.recalculate);
            this.submitting = true;
            event.target.submit();
        },
        uuid() {
            if (window.crypto?.randomUUID) {
                return window.crypto.randomUUID();
            }

            return Math.random().toString(36).slice(2, 10);
        },
    },
};
</script>

<style scoped>
.table td,
.table th {
    vertical-align: middle;
}
</style>

