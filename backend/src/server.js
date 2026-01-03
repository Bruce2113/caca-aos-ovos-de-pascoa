require('dotenv').config();
const express = require('express');
const cors = require('cors');
const connectDB = require('./config/db');

const auth = require('./routes/auth');
const shoppings = require('./routes/shoppings');
const campanhas = require('./routes/campanhas');
const ovos = require('./routes/ovos');
const brindes = require('./routes/brindes');
const jogadores = require('./routes/jogadores');
const settings = require('./routes/settings');

const app = express();
const PORT = process.env.PORT || 3001;

connectDB();

app.use(cors());
app.use(express.json());

app.get('/api/ping', (req, res) => res.json({ ok: true, message: 'API Caça aos Ovos online' }));

app.use('/api/auth', auth);
app.use('/api/shoppings', shoppings);
app.use('/api/campanhas', campanhas);
app.use('/api/ovos', ovos);
app.use('/api/brindes', brindes);
app.use('/api/jogadores', jogadores);
app.use('/api/settings', settings);

app.use((req, res) => res.status(404).json({ ok:false, message: 'Rota não encontrada' }));

app.listen(PORT, () => console.log(`Backend rodando na porta ${PORT}`));
