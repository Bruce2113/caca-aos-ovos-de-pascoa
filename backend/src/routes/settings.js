const express = require('express');
const Setting = require('../models/Setting');
const router = express.Router();

router.get('/', async (req,res)=>{
  const items = await Setting.find().sort({ chave:1 });
  res.json(items);
});

router.post('/', async (req,res)=>{
  try {
    const { chave, valor } = req.body;
    const item = await Setting.findOneAndUpdate({ chave }, { valor }, { upsert:true, new:true });
    res.status(201).json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

module.exports = router;
