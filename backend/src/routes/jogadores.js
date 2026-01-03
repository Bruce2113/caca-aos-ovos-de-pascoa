const express = require('express');
const Jogador = require('../models/Jogador');
const router = express.Router();

router.get('/', async (req,res)=>{
  const lista = await Jogador.find().sort({ createdAt:-1 });
  res.json(lista);
});

router.post('/', async (req,res)=>{
  try {
    const item = await Jogador.create(req.body);
    res.status(201).json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

router.patch('/:id', async (req,res)=>{
  try {
    const item = await Jogador.findByIdAndUpdate(req.params.id, req.body, { new:true });
    res.json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

module.exports = router;
