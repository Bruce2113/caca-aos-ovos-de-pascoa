const express = require('express');
const Campanha = require('../models/Campanha');
const router = express.Router();

router.get('/', async (req,res)=>{
  const filtro = {};
  if (req.query.shoppingId) filtro.shopping = req.query.shoppingId;
  const lista = await Campanha.find(filtro).sort({ createdAt:-1 });
  res.json(lista);
});

router.post('/', async (req,res)=>{
  try {
    const item = await Campanha.create(req.body);
    res.status(201).json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

router.patch('/:id', async (req,res)=>{
  try {
    const item = await Campanha.findByIdAndUpdate(req.params.id, req.body, { new:true });
    res.json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

module.exports = router;
