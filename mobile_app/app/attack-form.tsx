import React, { useState, useEffect } from 'react';
import { StyleSheet, View, Text, TextInput, ScrollView, TouchableOpacity, Alert, ActivityIndicator, Modal, FlatList, KeyboardAvoidingView, Platform } from 'react-native';
import { useRouter, Stack, useLocalSearchParams } from 'expo-router';
import api from '@/services/api';
import { FontAwesome } from '@expo/vector-icons';
import { format } from 'date-fns';
import { id } from 'date-fns/locale';
import DateTimePicker from '@react-native-community/datetimepicker';

interface DropdownItem {
    id: number;
    name?: string;
    display_name?: string; // For PlantingArea
    [key: string]: any;
}

import { useAuth } from '@/context/AuthContext';

export default function AttackFormScreen() {
    const router = useRouter();
    const { user } = useAuth();
    const [loading, setLoading] = useState(false);
    const [submitting, setSubmitting] = useState(false);

    // Data for dropdowns
    // const [plantingAreas, setPlantingAreas] = useState<DropdownItem[]>([]); // Removed
    const [regencies, setRegencies] = useState<DropdownItem[]>([]);
    const [districts, setDistricts] = useState<DropdownItem[]>([]);
    const [villages, setVillages] = useState<DropdownItem[]>([]);
    const [commodities, setCommodities] = useState<DropdownItem[]>([]);
    const [varieties, setVarieties] = useState<DropdownItem[]>([]);
    const [pestTypes, setPestTypes] = useState<DropdownItem[]>([]);
    const [observationPeriods, setObservationPeriods] = useState<DropdownItem[]>([]);

    // Form State
    const [formData, setFormData] = useState({
        planting_area_id: '', // Optional now
        regency_id: '',
        district_id: '',
        village_id: '',
        commodity_id: '',
        variety_ids: [] as number[],
        total_area: '0', // Luas Hamparan

        pest_type_id: '',
        observation_period_id: '',
        observation_date: new Date().toISOString().split('T')[0],

        // Sisa Serangan
        remaining_light: '0',
        remaining_moderate: '0',
        remaining_severe: '0',
        remaining_puso: '0',

        // Tambah Serangan (Baru)
        new_light: '0',
        new_moderate: '0',
        new_severe: '0',
        new_puso: '0',

        // Pengurangan
        controlled_area: '0',
        harvested_area: '0',

        // Waspada
        alert_area: '0',

        // Calculated fields (Final)
        final_light: '0',
        final_moderate: '0',
        final_severe: '0',
        final_puso: '0',

        total_attack_area: '0',
        notes: '',
    });

    // Calculated Totals for Display
    const [totals, setTotals] = useState({
        totalRemaining: 0,
        totalNew: 0,
        finalTotal: 0
    });

    // Modal State
    const [modalVisible, setModalVisible] = useState(false);
    const [showDatePicker, setShowDatePicker] = useState(false);
    const [currentSelection, setCurrentSelection] = useState<'regency' | 'district' | 'village' | 'commodity' | 'variety' | 'pest_type' | 'period' | null>(null);

    const onChangeDate = (event: any, selectedDate?: Date) => {
        const currentDate = selectedDate || new Date(formData.observation_date);
        setShowDatePicker(Platform.OS === 'ios');
        setFormData({ ...formData, observation_date: currentDate.toISOString().split('T')[0] });
    };

    useEffect(() => {
        fetchInitialDropdowns();
    }, []);

    // Auto-fill logic for Penyuluh
    useEffect(() => {
        // @ts-ignore
        if (user?.role?.name === 'penyuluh' && !attackId) {
            setFormData(prev => ({
                ...prev,
                regency_id: user.regency_id?.toString() || '',
                district_id: user.district_id?.toString() || '',
                village_id: user.village_id?.toString() || ''
            }));
        }
    }, [user, attackId]);

    // Cascading Effects
    useEffect(() => {
        if (formData.regency_id) fetchDistricts(formData.regency_id);
    }, [formData.regency_id]);

    useEffect(() => {
        if (formData.district_id) fetchVillages(formData.district_id);
    }, [formData.district_id]);

    useEffect(() => {
        if (formData.commodity_id) fetchVarieties(formData.commodity_id);
    }, [formData.commodity_id]);

    useEffect(() => {
        calculateAll();
    }, [
        formData.remaining_light, formData.remaining_moderate, formData.remaining_severe, formData.remaining_puso,
        formData.new_light, formData.new_moderate, formData.new_severe, formData.new_puso,
        formData.controlled_area, formData.harvested_area
    ]);

    const fetchInitialDropdowns = async () => {
        setLoading(true);
        try {
            const [regRes, comRes, pestsRes, periodsRes] = await Promise.all([
                api.get('/dropdowns/regencies'),
                api.get('/dropdowns/commodities'),
                api.get('/dropdowns/pest-types'),
                api.get('/dropdowns/observation-periods'), // Already filtered by is_active=true in backend
            ]);
            setRegencies(regRes.data);
            setCommodities(comRes.data);
            setPestTypes(pestsRes.data);
            setObservationPeriods(periodsRes.data);
        } catch (error) {
            console.error('Error fetching dropdowns', error);
            Alert.alert('Error', 'Gagal memuat data referensi');
        } finally {
            setLoading(false);
        }
    };

    const fetchDistricts = async (regencyId: string) => {
        try {
            const res = await api.get(`/dropdowns/districts/${regencyId}`);
            setDistricts(res.data);
        } catch (error) { console.error(error); }
    };

    const fetchVillages = async (districtId: string) => {
        try {
            const res = await api.get(`/dropdowns/villages/${districtId}`);
            setVillages(res.data);
        } catch (error) { console.error(error); }
    };

    const fetchVarieties = async (commodityId: string) => {
        try {
            const res = await api.get(`/dropdowns/varieties/${commodityId}`);
            setVarieties(res.data);
        } catch (error) { console.error(error); }
    };

    const calculateAll = () => {
        // 1. Jumlah Sisa
        const remainingLight = parseFloat(formData.remaining_light) || 0;
        const remainingModerate = parseFloat(formData.remaining_moderate) || 0;
        const remainingSevere = parseFloat(formData.remaining_severe) || 0;
        const remainingPuso = parseFloat(formData.remaining_puso) || 0;

        const totalRemaining = remainingLight + remainingModerate + remainingSevere + remainingPuso;

        // 2. Jumlah Tambah
        const newLight = parseFloat(formData.new_light) || 0;
        const newModerate = parseFloat(formData.new_moderate) || 0;
        const newSevere = parseFloat(formData.new_severe) || 0;
        const newPuso = parseFloat(formData.new_puso) || 0;

        const totalNew = newLight + newModerate + newSevere + newPuso;

        // 3. Keadaan Akhir
        const totalBeforeControl = totalRemaining + totalNew;
        const finalTotal = Math.max(0, totalBeforeControl);

        // Distribution logic
        const finalLight = (remainingLight + newLight) * (finalTotal / totalBeforeControl || 0);
        const finalModerate = (remainingModerate + newModerate) * (finalTotal / totalBeforeControl || 0);
        const finalSevere = (remainingSevere + newSevere) * (finalTotal / totalBeforeControl || 0);
        const finalPuso = (remainingPuso + newPuso) * (finalTotal / totalBeforeControl || 0);

        setTotals({
            totalRemaining,
            totalNew,
            finalTotal
        });

        setFormData(prev => ({
            ...prev,
            final_light: finalLight.toFixed(2),
            final_moderate: finalModerate.toFixed(2),
            final_severe: finalSevere.toFixed(2),
            final_puso: finalPuso.toFixed(2),
            total_attack_area: finalTotal.toFixed(2)
        }));
    };

    const { id: attackId } = useLocalSearchParams();
    const isEditMode = !!attackId;

    useEffect(() => {
        if (isEditMode) {
            fetchAttackDetail();
        }
    }, [attackId]);

    const fetchAttackDetail = async () => {
        setLoading(true);
        try {
            const response = await api.get(`/attacks/${attackId}`);
            const data = response.data.data || response.data;

            setFormData({
                planting_area_id: data.planting_area_id?.toString() || '',
                regency_id: data.regency_id?.toString() || '',
                district_id: data.district_id?.toString() || '',
                village_id: data.village_id?.toString() || '',
                commodity_id: data.commodity_id?.toString() || '',
                variety_ids: data.varieties?.map((v: any) => v.id) || [],
                total_area: data.total_area?.toString() || '0',

                pest_type_id: data.pest_type_id?.toString() || '',
                observation_period_id: data.observation_period_id?.toString() || '',
                observation_date: data.observation_date,

                // Sisa Serangan
                remaining_light: data.remaining_light?.toString() || '0',
                remaining_moderate: data.remaining_moderate?.toString() || '0',
                remaining_severe: data.remaining_severe?.toString() || '0',
                remaining_puso: data.remaining_puso?.toString() || '0',

                // Tambah Serangan
                new_light: data.new_light?.toString() || '0',
                new_moderate: data.new_moderate?.toString() || '0',
                new_severe: data.new_severe?.toString() || '0',
                new_puso: data.new_puso?.toString() || '0',

                // Pengurangan
                controlled_area: data.controlled_area?.toString() || '0',
                harvested_area: data.harvested_area?.toString() || '0',

                // Waspada
                alert_area: data.alert_area?.toString() || '0',

                // Final
                final_light: data.final_light?.toString() || '0',
                final_moderate: data.final_moderate?.toString() || '0',
                final_severe: data.final_severe?.toString() || '0',
                final_puso: data.final_puso?.toString() || '0',

                total_attack_area: data.total_attack_area?.toString() || '0',
                notes: data.notes || '',
            });

            // Trigger fetches for cascading
            if (data.regency_id) fetchDistricts(data.regency_id);
            if (data.district_id) fetchVillages(data.district_id);
            if (data.commodity_id) fetchVarieties(data.commodity_id);

        } catch (error) {
            console.error('Error fetching attack detail for edit', error);
            Alert.alert('Error', 'Gagal memuat data serangan');
        } finally {
            setLoading(false);
        }
    };

    const handleSubmit = async () => {
        if (!formData.regency_id || !formData.district_id || !formData.village_id || !formData.commodity_id || !formData.pest_type_id || !formData.observation_period_id) {
            Alert.alert('Validasi', 'Mohon lengkapi Lokasi (Kab/Kec/Desa), Komoditas, OPT, dan Periode');
            return;
        }

        setSubmitting(true);
        try {
            if (isEditMode) {
                await api.put(`/attacks/${attackId}`, formData);
                Alert.alert('Sukses', 'Laporan serangan berhasil diperbarui', [
                    { text: 'OK', onPress: () => router.back() }
                ]);
            } else {
                await api.post('/attacks', formData);
                Alert.alert('Sukses', 'Laporan serangan berhasil disimpan', [
                    { text: 'OK', onPress: () => router.back() }
                ]);
            }
        } catch (error: any) {
            console.error('Submit error', error);
            const msg = error.response?.data?.message || 'Gagal menyimpan laporan';
            Alert.alert('Error', msg);
        } finally {
            setSubmitting(false);
        }
    };

    const openSelection = (type: 'regency' | 'district' | 'village' | 'commodity' | 'variety' | 'pest_type' | 'period') => {
        // @ts-ignore
        if (user?.role?.name === 'penyuluh') {
            if (type === 'regency' || type === 'district' || type === 'village') return;
        }

        if (type === 'district' && !formData.regency_id) {
            Alert.alert('Info', 'Pilih Kabupaten terlebih dahulu');
            return;
        }
        if (type === 'village' && !formData.district_id) {
            Alert.alert('Info', 'Pilih Kecamatan terlebih dahulu');
            return;
        }
        if (type === 'variety' && !formData.commodity_id) {
            Alert.alert('Info', 'Pilih Komoditas terlebih dahulu');
            return;
        }
        setCurrentSelection(type);
        setModalVisible(true);
    };

    const handleSelect = (item: DropdownItem) => {
        if (currentSelection === 'regency') {
            setFormData({ ...formData, regency_id: item.id.toString(), district_id: '', village_id: '' });
        } else if (currentSelection === 'district') {
            setFormData({ ...formData, district_id: item.id.toString(), village_id: '' });
        } else if (currentSelection === 'village') {
            setFormData({ ...formData, village_id: item.id.toString() });
        } else if (currentSelection === 'commodity') {
            setFormData({ ...formData, commodity_id: item.id.toString(), variety_ids: [] });
        } else if (currentSelection === 'variety') {
            // Multi-select logic
            let newIds = [...formData.variety_ids];
            if (newIds.includes(item.id)) {
                newIds = newIds.filter(id => id !== item.id);
            } else {
                newIds.push(item.id);
            }
            setFormData({ ...formData, variety_ids: newIds });
            // Don't close modal properly for multi-select, but for now let's keep it simple: 
            // IF implementing multi-select, UI needs to show selected state.
            // For simplicity in this step, I'll allow selecting ONE by one or just toggle. 
            // Let's make it so clicking toggles, and we need a "Done" button in modal? 
            // Or just simple single select for now if user interaction pattern allows?
            // Web uses select2 multiple. 
            // Let's assume user taps multiple times. 
            return; // Don't close modal
        } else if (currentSelection === 'pest_type') {
            setFormData({ ...formData, pest_type_id: item.id.toString() });
        } else if (currentSelection === 'period') {
            setFormData({ ...formData, observation_period_id: item.id.toString() });
        }

        if (currentSelection !== 'variety') {
            setModalVisible(false);
            setCurrentSelection(null);
        }
    };

    const isVarietySelected = (id: number) => formData.variety_ids.includes(id);

    const getSelectionData = () => {
        if (currentSelection === 'regency') return regencies;
        if (currentSelection === 'district') return districts;
        if (currentSelection === 'village') return villages;
        if (currentSelection === 'commodity') return commodities;
        if (currentSelection === 'variety') return varieties;
        if (currentSelection === 'pest_type') return pestTypes;
        if (currentSelection === 'period') return observationPeriods;
        return [];
    };

    const getDisplayValue = () => {
        const regency = regencies.find(r => r.id.toString() === formData.regency_id);
        const district = districts.find(d => d.id.toString() === formData.district_id);
        const village = villages.find(v => v.id.toString() === formData.village_id);
        const commodity = commodities.find(c => c.id.toString() === formData.commodity_id);
        const pest = pestTypes.find(p => p.id.toString() === formData.pest_type_id);
        const period = observationPeriods.find(p => p.id.toString() === formData.observation_period_id);

        const selectedVarNames = varieties
            .filter(v => formData.variety_ids.includes(v.id))
            .map(v => v.name)
            .join(', ');

        return {
            regency: regency ? regency.name : 'Pilih Kabupaten',
            district: district ? district.name : 'Pilih Kecamatan',
            village: village ? village.name : 'Pilih Desa',
            commodity: commodity ? commodity.name : 'Pilih Komoditas',
            variety: selectedVarNames || 'Pilih Varietas',
            pest: pest ? pest.name : 'Pilih Jenis OPT',
            period: period ? period.name : 'Pilih Periode'
        };
    };

    const display = getDisplayValue();

    const renderInputSection = (title: string, prefix: string, color: string) => (
        <View style={styles.section}>
            <Text style={[styles.sectionTitle, { color }]}>{title}</Text>
            <View style={styles.grid}>
                <View style={styles.col}>
                    <Text style={styles.inputLabel}>Ringan</Text>
                    <TextInput
                        style={styles.numberInput}
                        keyboardType="numeric"
                        value={formData[`${prefix}_light` as keyof typeof formData] as string}
                        onChangeText={t => setFormData({ ...formData, [`${prefix}_light`]: t })}
                        placeholder="0"
                    />
                </View>
                <View style={styles.col}>
                    <Text style={styles.inputLabel}>Sedang</Text>
                    <TextInput
                        style={styles.numberInput}
                        keyboardType="numeric"
                        value={formData[`${prefix}_moderate` as keyof typeof formData] as string}
                        onChangeText={t => setFormData({ ...formData, [`${prefix}_moderate`]: t })}
                        placeholder="0"
                    />
                </View>
                <View style={styles.col}>
                    <Text style={styles.inputLabel}>Berat</Text>
                    <TextInput
                        style={styles.numberInput}
                        keyboardType="numeric"
                        value={formData[`${prefix}_severe` as keyof typeof formData] as string}
                        onChangeText={t => setFormData({ ...formData, [`${prefix}_severe`]: t })}
                        placeholder="0"
                    />
                </View>
                <View style={styles.col}>
                    <Text style={styles.inputLabel}>Puso</Text>
                    <TextInput
                        style={[styles.numberInput, { backgroundColor: '#ffebee' }]}
                        keyboardType="numeric"
                        value={formData[`${prefix}_puso` as keyof typeof formData] as string}
                        onChangeText={t => setFormData({ ...formData, [`${prefix}_puso`]: t })}
                        placeholder="0"
                    />
                </View>
            </View>
        </View>
    );

    const isPenyuluh = user?.role?.name === 'penyuluh' && !attackId;

    return (
        <KeyboardAvoidingView behavior={Platform.OS === 'ios' ? 'padding' : undefined} style={{ flex: 1 }}>
            <ScrollView style={styles.container}>
                <Stack.Screen options={{
                    title: isEditMode ? 'Edit Serangan' : 'Lapor Serangan',
                    headerStyle: { backgroundColor: '#116D3C' },
                    headerTintColor: '#fff',
                }} />

                {loading ? (
                    <ActivityIndicator size="large" color="#116D3C" style={{ marginTop: 20 }} />
                ) : (
                    <View style={styles.form}>

                        {/* 1. Informasi Dasar */}
                        <Text style={styles.groupTitle}>Informasi Pengamatan</Text>

                        <Text style={styles.label}>Periode Pengamatan *</Text>
                        <TouchableOpacity style={styles.selectButton} onPress={() => openSelection('period')}>
                            <Text style={styles.selectText}>{display.period}</Text>
                            <FontAwesome name="chevron-down" size={14} color="#666" />
                        </TouchableOpacity>

                        <Text style={styles.label}>Tanggal Pengamatan</Text>
                        <TouchableOpacity style={styles.selectButton} onPress={() => setShowDatePicker(true)}>
                            <Text style={styles.selectText}>
                                {format(new Date(formData.observation_date), 'EEEE, dd MMMM yyyy', { locale: id })}
                            </Text>
                            <FontAwesome name="calendar" size={14} color="#666" />
                        </TouchableOpacity>

                        {showDatePicker && (
                            <DateTimePicker
                                testID="dateTimePicker"
                                value={new Date(formData.observation_date)}
                                mode="date"
                                display={Platform.OS === 'ios' ? 'spinner' : 'default'}
                                onChange={onChangeDate}
                            />
                        )}

                        <View style={styles.divider} />
                        <Text style={styles.groupTitle}>Lokasi & Komoditas</Text>

                        <Text style={styles.label}>Kabupaten *</Text>
                        <TouchableOpacity
                            style={[styles.selectButton, isPenyuluh && styles.disabledInput]}
                            onPress={() => !isPenyuluh && openSelection('regency')}
                            disabled={isPenyuluh}
                        >
                            <Text style={styles.selectText}>{display.regency}</Text>
                            <FontAwesome name={isPenyuluh ? "lock" : "chevron-down"} size={14} color="#666" />
                        </TouchableOpacity>

                        <Text style={styles.label}>Kecamatan *</Text>
                        <TouchableOpacity
                            style={[styles.selectButton, isPenyuluh && styles.disabledInput]}
                            onPress={() => !isPenyuluh && openSelection('district')}
                            disabled={isPenyuluh}
                        >
                            <Text style={styles.selectText}>{display.district}</Text>
                            <FontAwesome name={isPenyuluh ? "lock" : "chevron-down"} size={14} color="#666" />
                        </TouchableOpacity>

                        <Text style={styles.label}>Desa/Kelurahan *</Text>
                        <TouchableOpacity
                            style={[styles.selectButton, isPenyuluh && styles.disabledInput]}
                            onPress={() => !isPenyuluh && openSelection('village')}
                            disabled={isPenyuluh}
                        >
                            <Text style={styles.selectText}>{display.village}</Text>
                            <FontAwesome name={isPenyuluh ? "lock" : "chevron-down"} size={14} color="#666" />
                        </TouchableOpacity>

                        <Text style={styles.label}>Komoditas *</Text>
                        <TouchableOpacity style={styles.selectButton} onPress={() => openSelection('commodity')}>
                            <Text style={styles.selectText}>{display.commodity}</Text>
                            <FontAwesome name="chevron-down" size={14} color="#666" />
                        </TouchableOpacity>

                        <Text style={styles.label}>Varietas</Text>
                        <TouchableOpacity style={styles.selectButton} onPress={() => openSelection('variety')}>
                            <Text style={styles.selectText} numberOfLines={1}>{display.variety}</Text>
                            <FontAwesome name="chevron-down" size={14} color="#666" />
                        </TouchableOpacity>

                        <Text style={styles.label}>Jenis OPT *</Text>
                        <TouchableOpacity style={styles.selectButton} onPress={() => openSelection('pest_type')}>
                            <Text style={styles.selectText}>{display.pest}</Text>
                            <FontAwesome name="chevron-down" size={14} color="#666" />
                        </TouchableOpacity>

                        <Text style={styles.label}>Luas Hamparan (Ha) *</Text>
                        <TextInput
                            style={styles.input}
                            value={formData.total_area}
                            onChangeText={(t) => setFormData({ ...formData, total_area: t })}
                            keyboardType="numeric"
                            placeholder="0"
                        />

                        <View style={styles.divider} />

                        {/* 2. Sisa Serangan */}
                        {renderInputSection('Sisa Serangan (Periode Lalu)', 'remaining', '#d32f2f')}

                        {/* 3. Tambah Serangan */}
                        {renderInputSection('Tambah Serangan (Baru)', 'new', '#0288d1')}

                        {/* 4. Pengurangan & Waspada */}
                        <View style={styles.row}>
                            <View style={styles.halfCol}>
                                <Text style={styles.label}>Luas Terkendali</Text>
                                <TextInput
                                    style={styles.input}
                                    value={formData.controlled_area}
                                    onChangeText={(t) => setFormData({ ...formData, controlled_area: t })}
                                    keyboardType="numeric"
                                    placeholder="0"
                                />
                            </View>
                            <View style={styles.halfCol}>
                                <Text style={styles.label}>Luas Panen</Text>
                                <TextInput
                                    style={styles.input}
                                    value={formData.harvested_area}
                                    onChangeText={(t) => setFormData({ ...formData, harvested_area: t })}
                                    keyboardType="numeric"
                                    placeholder="0"
                                />
                            </View>
                        </View>

                        <Text style={styles.label}>Luas Area Waspada</Text>
                        <TextInput
                            style={styles.input}
                            value={formData.alert_area}
                            onChangeText={(t) => setFormData({ ...formData, alert_area: t })}
                            keyboardType="numeric"
                            placeholder="0"
                        />

                        {/* 5. Summary */}
                        <View style={styles.summaryBox}>
                            <Text style={styles.summaryTitle}>Keadaan Serangan Akhir</Text>
                            <View style={styles.summaryGrid}>
                                <View style={styles.summaryItem}>
                                    <Text style={styles.summaryLabel}>Total Sisa</Text>
                                    <Text style={styles.summaryValue}>{totals.totalRemaining.toFixed(2)} Ha</Text>
                                </View>
                                <View style={styles.summaryItem}>
                                    <Text style={styles.summaryLabel}>Total Baru</Text>
                                    <Text style={styles.summaryValue}>{totals.totalNew.toFixed(2)} Ha</Text>
                                </View>
                                <View style={[styles.summaryItem, styles.totalItem]}>
                                    <Text style={[styles.summaryLabel, { color: '#fff' }]}>Total Serangan</Text>
                                    <Text style={[styles.summaryValue, { color: '#fff', fontSize: 18 }]}>{totals.finalTotal.toFixed(2)} Ha</Text>
                                </View>
                            </View>
                        </View>

                        <Text style={styles.label}>Catatan</Text>
                        <TextInput
                            style={[styles.input, styles.textArea]}
                            value={formData.notes}
                            onChangeText={(text) => setFormData({ ...formData, notes: text })}
                            multiline
                            numberOfLines={4}
                            placeholder="Catatan tambahan..."
                        />

                        <TouchableOpacity
                            style={styles.submitButton}
                            onPress={handleSubmit}
                            disabled={submitting}
                        >
                            {submitting ? (
                                <ActivityIndicator color="#fff" />
                            ) : (
                                <Text style={styles.submitButtonText}>Simpan Laporan</Text>
                            )}
                        </TouchableOpacity>

                    </View>
                )}

                {/* Selection Modal */}
                <Modal
                    animationType="slide"
                    transparent={true}
                    visible={modalVisible}
                    onRequestClose={() => setModalVisible(false)}
                >
                    <View style={styles.modalOverlay}>
                        <View style={styles.modalContent}>
                            <View style={styles.modalHeader}>
                                <Text style={styles.modalTitle}>
                                    {currentSelection === 'variety' ? 'Pilih Varietas' : 'Pilih Data'}
                                </Text>
                                <TouchableOpacity onPress={() => {
                                    setModalVisible(false);
                                    if (currentSelection === 'variety') setCurrentSelection(null);
                                }}>
                                    <Text style={styles.closeText}>
                                        {currentSelection === 'variety' ? 'Selesai' : 'Tutup'}
                                    </Text>
                                </TouchableOpacity>
                            </View>
                            <FlatList
                                data={getSelectionData()}
                                keyExtractor={(item) => item.id.toString()}
                                renderItem={({ item }) => (
                                    <TouchableOpacity
                                        style={[
                                            styles.modalItem,
                                            currentSelection === 'variety' && isVarietySelected(item.id) && { backgroundColor: '#e8f5e9' }
                                        ]}
                                        onPress={() => handleSelect(item)}
                                    >
                                        <Text style={[
                                            styles.itemText,
                                            currentSelection === 'variety' && isVarietySelected(item.id) && { color: '#116D3C', fontWeight: 'bold' }
                                        ]}>
                                            {item.name}
                                            {currentSelection === 'variety' && isVarietySelected(item.id) && ' ✓'}
                                        </Text>
                                    </TouchableOpacity>
                                )}
                            />
                        </View>
                    </View>
                </Modal>

            </ScrollView>
        </KeyboardAvoidingView>
    );
}

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: '#fff',
    },
    form: {
        padding: 20,
        paddingBottom: 50,
    },
    groupTitle: {
        fontSize: 18,
        fontWeight: 'bold',
        color: '#116D3C',
        marginBottom: 15,
        marginTop: 5,
    },
    section: {
        marginBottom: 20,
        backgroundColor: '#fafafa',
        padding: 15,
        borderRadius: 10,
        borderWidth: 1,
        borderColor: '#eee',
    },
    sectionTitle: {
        fontSize: 16,
        fontWeight: 'bold',
        marginBottom: 10,
    },
    label: {
        fontSize: 14,
        fontWeight: '600',
        marginBottom: 6,
        color: '#333',
        marginTop: 10,
    },
    input: {
        borderWidth: 1,
        borderColor: '#ddd',
        borderRadius: 8,
        padding: 12,
        fontSize: 16,
        backgroundColor: '#fff',
    },
    selectButton: {
        borderWidth: 1,
        borderColor: '#ddd',
        borderRadius: 8,
        padding: 12,
        backgroundColor: '#fff',
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
    },
    selectText: {
        fontSize: 16,
        color: '#333',
    },
    textArea: {
        height: 80,
        textAlignVertical: 'top',
    },
    grid: {
        flexDirection: 'row',
        flexWrap: 'wrap',
        justifyContent: 'space-between',
    },
    col: {
        width: '48%',
        marginBottom: 10,
    },
    inputLabel: {
        fontSize: 12,
        color: '#666',
        marginBottom: 4,
    },
    numberInput: {
        borderWidth: 1,
        borderColor: '#ddd',
        borderRadius: 6,
        padding: 8,
        fontSize: 14,
        backgroundColor: '#fff',
        textAlign: 'center',
    },
    row: {
        flexDirection: 'row',
        justifyContent: 'space-between',
    },
    halfCol: {
        width: '48%',
    },
    divider: {
        height: 1,
        backgroundColor: '#eee',
        marginVertical: 20,
    },
    summaryBox: {
        backgroundColor: '#E8F5E9',
        borderRadius: 10,
        padding: 15,
        marginTop: 20,
        marginBottom: 10,
    },
    summaryTitle: {
        fontSize: 16,
        fontWeight: 'bold',
        color: '#116D3C',
        marginBottom: 10,
        textAlign: 'center',
    },
    summaryGrid: {
        gap: 10,
    },
    summaryItem: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
    },
    summaryLabel: {
        fontSize: 14,
        color: '#333',
    },
    summaryValue: {
        fontSize: 14,
        fontWeight: 'bold',
    },
    totalItem: {
        backgroundColor: '#116D3C',
        padding: 10,
        borderRadius: 8,
        marginTop: 5,
    },
    submitButton: {
        backgroundColor: '#116D3C',
        padding: 16,
        borderRadius: 10,
        alignItems: 'center',
        marginTop: 30,
        marginBottom: 30,
        shadowColor: "#000",
        shadowOffset: { width: 0, height: 2 },
        shadowOpacity: 0.2,
        shadowRadius: 4,
        elevation: 4,
    },
    submitButtonText: {
        color: '#fff',
        fontSize: 18,
        fontWeight: 'bold',
    },
    // Modal Styles
    modalOverlay: {
        flex: 1,
        justifyContent: 'flex-end',
        backgroundColor: 'rgba(0,0,0,0.5)',
    },
    modalContent: {
        backgroundColor: '#fff',
        borderTopLeftRadius: 20,
        borderTopRightRadius: 20,
        height: '60%',
        padding: 20,
    },
    modalHeader: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        marginBottom: 15,
        paddingBottom: 15,
        borderBottomWidth: 1,
        borderBottomColor: '#eee',
    },
    modalTitle: {
        fontSize: 18,
        fontWeight: 'bold',
    },
    closeText: {
        color: '#116D3C',
        fontSize: 16,
        fontWeight: 'bold',
    },
    modalItem: {
        paddingVertical: 15,
        borderBottomWidth: 1,
        borderBottomColor: '#f0f0f0',
    },
    itemText: {
        fontSize: 16,
        color: '#333',
    },
    disabledInput: {
        backgroundColor: '#f5f5f5',
        borderColor: '#eee',
    },
});
